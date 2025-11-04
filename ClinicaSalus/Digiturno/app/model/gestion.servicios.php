<?php
// CRÍTICO: Corregir la ruta. Reemplazar la ruta absoluta de XAMPP con una ruta relativa robusta.
// Se asume que 'funcion.php' está en el directorio 'controller' y este archivo en 'model'.
require_once "../controller/funcion.php"; 

class Servicio {

    // --- READ Operations ---

    /**
     * Lista todos los servicios y permite buscar por nombre o descripción.
     * @param string|null $busqueda Texto a buscar.
     * @return array Lista de servicios.
     */
    public static function listar(string $busqueda = null): array {
        $conexion = conectarBD();
        $servicios = [];
        $query = "SELECT cod_ser, nom_ser, des_ser, mod_ser FROM servicios";
        $condiciones = [];
        $parametros = [];
        $tipos = "";

        if ($busqueda) {
            $condiciones[] = "(nom_ser LIKE ? OR des_ser LIKE ?)";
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
             error_log("Error de preparación en listar servicios: " . $conexion->error);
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
            $servicios[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $servicios;
    }

    /**
     * Obtiene un servicio específico por su código.
     * @param int $cod_ser Código del servicio.
     * @return array|null Datos del servicio o null si no se encuentra.
     */
    public static function obtenerPorId(int $cod_ser): ?array {
        $conexion = conectarBD();
        $query = "SELECT cod_ser, nom_ser, des_ser, mod_ser FROM servicios WHERE cod_ser = ?";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) {
             error_log("Error de preparación en obtenerPorId servicio: " . $conexion->error);
             $conexion->close();
             return null;
        }

        $stmt->bind_param("i", $cod_ser);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $servicio = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        // Devolvemos null si no se encuentra nada
        return $servicio ?: null; 
    }

    // --- CREATE Operation ---

    /**
     * Agrega un nuevo servicio, verificando que el nombre no exista.
     * @param string $nom_ser Nombre del servicio.
     * @param string $des_ser Descripción del servicio.
     * @param string $mod_ser Modalidad del servicio.
     * @return bool True si se agregó, false si ya existe o hubo error.
     */
    public static function agregar(string $nom_ser, string $des_ser, string $mod_ser): bool {
        $conexion = conectarBD();

        // 1. Verificar si el nombre de servicio ya existe
        $queryVerificar = "SELECT COUNT(*) FROM servicios WHERE nom_ser = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        if ($stmtVerificar === false) { 
             error_log("Error de preparación de verificación en agregar servicio: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificar->bind_param("s", $nom_ser);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false; // El servicio ya existe
        }

        // 2. Insertar
        $query = "INSERT INTO servicios (nom_ser, des_ser, mod_ser) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de inserción en agregar servicio: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("sss", $nom_ser, $des_ser, $mod_ser);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- UPDATE Operation ---

    /**
     * Edita un servicio existente, verificando unicidad del nombre.
     * @param int $cod_ser Código del servicio a editar.
     * @param string $nom_ser Nuevo nombre del servicio.
     * @param string $des_ser Nueva descripción del servicio.
     * @param string $mod_ser Nueva modalidad del servicio.
     * @return bool True si se editó, false si el nombre ya está en uso o hubo error.
     */
    public static function editar(int $cod_ser, string $nom_ser, string $des_ser, string $mod_ser): bool {
        $conexion = conectarBD();

        // 1. Verificar si el nuevo nombre de servicio ya existe y no pertenece al servicio actual
        $queryVerificar = "SELECT COUNT(*) FROM servicios WHERE nom_ser = ? AND cod_ser != ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        if ($stmtVerificar === false) { 
             error_log("Error de preparación de verificación en editar servicio: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificar->bind_param("si", $nom_ser, $cod_ser);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false; // El nombre de servicio ya está en uso por otro servicio
        }

        // 2. Actualizar
        $query = "UPDATE servicios SET nom_ser = ?, des_ser = ?, mod_ser = ? WHERE cod_ser = ?";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de actualización en editar servicio: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("sssi", $nom_ser, $des_ser, $mod_ser, $cod_ser);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- DELETE Operation ---

    /**
     * Elimina un servicio existente.
     * Se recomienda verificar que no esté asociado a citas u otras tablas para evitar errores de clave foránea.
     * @param int $cod_ser Código del servicio a eliminar.
     * @return bool True si se eliminó, false si hubo error (incluyendo error de clave foránea).
     */
    public static function eliminar(int $cod_ser): bool {
        $conexion = conectarBD();

        // Lógica de verificación de uso (Foreign Key Check) omitida, 
        // pero se recomienda en producción como se indicó en el código original.

        $query = "DELETE FROM servicios WHERE cod_ser = ?";
        $stmt = $conexion->prepare($query);
        if ($stmt === false) { 
             error_log("Error de preparación de eliminación en eliminar servicio: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmt->bind_param("i", $cod_ser);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();

        // Si $resultado es false, pudo ser por error SQL o por clave foránea.
        return $resultado;
    }
}
?>