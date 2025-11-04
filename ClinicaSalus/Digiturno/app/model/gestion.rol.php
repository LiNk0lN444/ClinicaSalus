<?php
// CRÍTICO: Corregir la ruta. Se asume que 'funcion.php' está en un directorio conocido.
// Si este archivo está en '../model/' y 'funcion.php' está en '../controller/', la ruta es incorrecta.
// Una ruta relativa robusta sería:
require_once "../controller/funcion.php"; 

class Rol {

    // --- READ Operations ---

    /**
     * Lista todos los roles y permite buscar por nombre o descripción.
     * @param string|null $busqueda Texto a buscar.
     * @return array Lista de roles.
     */
    public static function listar(string $busqueda = null): array {
        $conexion = conectarBD();
        $roles = [];
        $query = "SELECT cod_rol, nom_rol, des_rol FROM rol";
        $condiciones = [];
        $parametros = [];
        $tipos = "";

        if ($busqueda) {
            $condiciones[] = "(nom_rol LIKE ? OR des_rol LIKE ?)";
            // Se usa el valor de la búsqueda para ambos parámetros
            $like_busqueda = "%" . $busqueda . "%"; 
            $parametros[] = $like_busqueda;
            $parametros[] = $like_busqueda;
            $tipos .= "ss";
        }

        if (!empty($condiciones)) {
            $query .= " WHERE " . implode(" AND ", $condiciones);
        }

        $stmt = $conexion->prepare($query);

        if ($stmt === false) {
             error_log("Error de preparación en listar roles: " . $conexion->error);
             $conexion->close();
             return [];
        }

        if (!empty($parametros)) {
            // CRÍTICO: El uso de '...' (spread operator) en bind_param requiere PHP 5.6+.
            // Si usas una versión anterior, debes usar call_user_func_array.
            $stmt->bind_param($tipos, ...$parametros);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($fila = $resultado->fetch_assoc()) {
            $roles[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $roles;
    }

    /**
     * Obtiene un rol específico por su código.
     * @param int $cod_rol Código del rol.
     * @return array|null Datos del rol o null si no se encuentra.
     */
    public static function obtenerPorId(int $cod_rol): ?array {
        $conexion = conectarBD();
        $query = "SELECT cod_rol, nom_rol, des_rol FROM rol WHERE cod_rol = ?";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) {
             error_log("Error de preparación en obtenerPorId rol: " . $conexion->error);
             $conexion->close();
             return null;
        }

        $stmt->bind_param("i", $cod_rol);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $rol = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        // Devolvemos null si no se encuentra nada
        return $rol ?: null; 
    }

    // --- CREATE Operation ---

    /**
     * Agrega un nuevo rol, verificando que el nombre no exista.
     * @param string $nom_rol Nombre del rol.
     * @param string $des_rol Descripción del rol.
     * @return bool True si se agregó, false si ya existe o hubo error.
     */
    public static function agregar(string $nom_rol, string $des_rol): bool {
        $conexion = conectarBD();

        // 1. Verificar si el nombre de rol ya existe
        $queryVerificar = "SELECT COUNT(*) FROM rol WHERE nom_rol = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        if ($stmtVerificar === false) { 
             error_log("Error de preparación de verificación en agregar rol: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificar->bind_param("s", $nom_rol);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false; // El rol ya existe
        }

        // 2. Insertar
        $query = "INSERT INTO rol (nom_rol, des_rol) VALUES (?, ?)";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de inserción en agregar rol: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("ss", $nom_rol, $des_rol);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- UPDATE Operation ---

    /**
     * Edita un rol existente, verificando unicidad del nombre.
     * @param int $cod_rol Código del rol a editar.
     * @param string $nom_rol Nuevo nombre del rol.
     * @param string $des_rol Nueva descripción del rol.
     * @return bool True si se editó, false si el nombre ya está en uso o hubo error.
     */
    public static function editar(int $cod_rol, string $nom_rol, string $des_rol): bool {
        $conexion = conectarBD();

        // 1. Verificar si el nuevo nombre de rol ya existe y no pertenece al rol actual
        $queryVerificar = "SELECT COUNT(*) FROM rol WHERE nom_rol = ? AND cod_rol != ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        if ($stmtVerificar === false) { 
             error_log("Error de preparación de verificación en editar rol: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificar->bind_param("si", $nom_rol, $cod_rol);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false; // El nombre de rol ya está en uso por otro rol
        }

        // 2. Actualizar
        $query = "UPDATE rol SET nom_rol = ?, des_rol = ? WHERE cod_rol = ?";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de actualización en editar rol: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("ssi", $nom_rol, $des_rol, $cod_rol);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- DELETE Operation ---

    /**
     * Elimina un rol existente, verificando que no esté en uso por ningún usuario.
     * @param int $cod_rol Código del rol a eliminar.
     * @return bool True si se eliminó, false si está en uso o hubo error.
     */
    public static function eliminar(int $cod_rol): bool {
        $conexion = conectarBD();

        // 1. Verificar uso en la tabla 'usuario' (Foreign Key Check)
        $queryVerificarUso = "SELECT COUNT(*) FROM usuario WHERE cod_rol = ?";
        $stmtVerificarUso = $conexion->prepare($queryVerificarUso);
        if ($stmtVerificarUso === false) { 
             error_log("Error de preparación de verificación de uso en eliminar rol: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificarUso->bind_param("i", $cod_rol);
        $stmtVerificarUso->execute();
        $stmtVerificarUso->bind_result($countUsuarios);
        $stmtVerificarUso->fetch();
        $stmtVerificarUso->close();

        if ($countUsuarios > 0) {
            $conexion->close();
            return false; // El rol está en uso
        }

        // 2. Eliminar
        $query = "DELETE FROM rol WHERE cod_rol = ?";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de eliminación en eliminar rol: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("i", $cod_rol);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}
?>