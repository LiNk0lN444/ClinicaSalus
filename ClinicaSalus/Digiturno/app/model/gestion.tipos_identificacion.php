<?php
// CRÍTICO: Corregir la ruta. Reemplazar la ruta absoluta de XAMPP con una ruta relativa robusta.
// Se asume que 'funcion.php' está en el directorio 'controller' y este archivo en 'model'.
require_once "../controller/funcion.php"; 

class TipoIdentificacion {

    // --- READ Operations ---

    /**
     * Lista todos los tipos de identificación y permite buscar por sigla o nombre.
     * @param string|null $busqueda Texto a buscar.
     * @return array Lista de tipos de identificación.
     */
    public static function listar(string $busqueda = null): array {
        $conexion = conectarBD();
        $tipos_identificacion = [];
        $query = "SELECT cod_tiid, sigla_tiid, nom_tiid FROM tipoidentificacion";
        $condiciones = [];
        $parametros = [];
        $tipos = "";

        if ($busqueda) {
            $condiciones[] = "(sigla_tiid LIKE ? OR nom_tiid LIKE ?)";
            // El valor de la búsqueda se usa para ambos parámetros
            $like_busqueda = "%" . $busqueda . "%"; 
            $parametros[] = $like_busqueda;
            $parametros[] = $like_busqueda;
            $tipos .= "ss";
        }

        if (!empty($condiciones)) {
            $query .= " WHERE " . implode(" AND ", $condiciones);
        }

        $stmt = $conexion->prepare($query);

        // CRÍTICO: Manejo de errores de preparación
        if ($stmt === false) {
             error_log("Error de preparación en listar tipos de identificación: " . $conexion->error);
             $conexion->close();
             return [];
        }

        if (!empty($parametros)) {
            // Uso de '...' (spread operator) para bind_param
            $stmt->bind_param($tipos, ...$parametros);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($fila = $resultado->fetch_assoc()) {
            $tipos_identificacion[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $tipos_identificacion;
    }

    /**
     * Obtiene un tipo de identificación específico por su código.
     * @param int $cod_tiid Código del tipo de identificación.
     * @return array|null Datos del tipo de identificación o null si no se encuentra.
     */
    public static function obtenerPorId(int $cod_tiid): ?array {
        $conexion = conectarBD();
        $query = "SELECT cod_tiid, sigla_tiid, nom_tiid FROM tipoidentificacion WHERE cod_tiid = ?";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) {
             error_log("Error de preparación en obtenerPorId tipo de identificación: " . $conexion->error);
             $conexion->close();
             return null;
        }

        $stmt->bind_param("i", $cod_tiid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $tipo_identificacion = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        // Devolvemos null si no se encuentra nada
        return $tipo_identificacion ?: null; 
    }

    // --- CREATE Operation ---

    /**
     * Agrega un nuevo tipo de identificación, verificando que la sigla y el nombre no existan.
     * @param string $sigla_tiid Sigla del tipo de identificación.
     * @param string $nom_tiid Nombre del tipo de identificación.
     * @return bool True si se agregó, false si ya existe o hubo error.
     */
    public static function agregar(string $sigla_tiid, string $nom_tiid): bool {
        $conexion = conectarBD();

        // 1. Verificar si la sigla o el nombre ya existen (CRÍTICO: Unicidad)
        $queryVerificar = "SELECT COUNT(*) FROM tipoidentificacion WHERE sigla_tiid = ? OR nom_tiid = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        if ($stmtVerificar === false) { 
             error_log("Error de preparación de verificación en agregar tipo de identificación: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificar->bind_param("ss", $sigla_tiid, $nom_tiid);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false; // Ya existe
        }

        // 2. Insertar
        $query = "INSERT INTO tipoidentificacion (sigla_tiid, nom_tiid) VALUES (?, ?)";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de inserción en agregar tipo de identificación: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("ss", $sigla_tiid, $nom_tiid);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- UPDATE Operation ---

    /**
     * Edita un tipo de identificación existente, verificando unicidad del nombre y la sigla.
     * @param int $cod_tiid Código del tipo de identificación a editar.
     * @param string $sigla_tiid Nueva sigla.
     * @param string $nom_tiid Nuevo nombre.
     * @return bool True si se editó, false si el nombre/sigla ya están en uso o hubo error.
     */
    public static function editar(int $cod_tiid, string $sigla_tiid, string $nom_tiid): bool {
        $conexion = conectarBD();

        // 1. Verificar si la nueva sigla o nombre ya existen y no pertenecen al tipo de identificación actual
        $queryVerificar = "SELECT COUNT(*) FROM tipoidentificacion WHERE (sigla_tiid = ? OR nom_tiid = ?) AND cod_tiid != ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        if ($stmtVerificar === false) { 
             error_log("Error de preparación de verificación en editar tipo de identificación: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificar->bind_param("ssi", $sigla_tiid, $nom_tiid, $cod_tiid);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false; // La sigla o el nombre ya están en uso por otro tipo de identificación
        }

        // 2. Actualizar
        $query = "UPDATE tipoidentificacion SET sigla_tiid = ?, nom_tiid = ? WHERE cod_tiid = ?";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de actualización en editar tipo de identificación: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("ssi", $sigla_tiid, $nom_tiid, $cod_tiid);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- DELETE Operation ---

    /**
     * Elimina un tipo de identificación, verificando que no esté en uso por ningún usuario.
     * @param int $cod_tiid Código del tipo de identificación a eliminar.
     * @return bool True si se eliminó, false si está en uso o hubo error.
     */
    public static function eliminar(int $cod_tiid): bool {
        $conexion = conectarBD();

        // 1. Verificar uso en la tabla 'usuario' (Foreign Key Check)
        $queryVerificarUso = "SELECT COUNT(*) FROM usuario WHERE cod_tiid = ?";
        $stmtVerificarUso = $conexion->prepare($queryVerificarUso);
        if ($stmtVerificarUso === false) { 
             error_log("Error de preparación de verificación de uso en eliminar tipo de identificación: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificarUso->bind_param("i", $cod_tiid);
        $stmtVerificarUso->execute();
        $stmtVerificarUso->bind_result($countUsuarios);
        $stmtVerificarUso->fetch();
        $stmtVerificarUso->close();

        if ($countUsuarios > 0) {
            $conexion->close();
            return false; // El tipo de identificación está en uso
        }

        // 2. Eliminar
        $query = "DELETE FROM tipoidentificacion WHERE cod_tiid = ?";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de eliminación en eliminar tipo de identificación: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("i", $cod_tiid);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}
?>