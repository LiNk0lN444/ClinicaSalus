<?php

// CORRECCIÓN CRÍTICA 1: Usar una ruta relativa robusta.
// Asumiendo que este archivo está en 'app/model' y 'funcion.php' en 'app/controller'
require_once __DIR__ . "/../coneccion/conexion.php";

// Incluir configuración si no está incluida
if (!defined('APP_NAME')) {
    require_once "../config.php";
}

class Usuario {

    /**
     * Registra un nuevo usuario en la base de datos, hasheando la contraseña.
     * @param string $nombre Nombre del usuario.
     * @param string $apellido Apellido del usuario.
     * @param string $numId Número de identificación.
     * @param string $tipoId Código del tipo de identificación.
     * @param string $correo Correo electrónico.
     * @param string $telefono Teléfono.
     * @param string $direccion Dirección.
     * @param string $fecha Fecha de nacimiento (YYYY-MM-DD).
     * @param int $rol Código del rol (asumido INT).
     * @param int $estado Código del estado (asumido INT).
     * @param string $clave Contraseña en texto plano.
     * @return bool True si el registro fue exitoso, false en caso contrario.
     */
    public static function registrar(
        string $nombre, 
        string $apellido, 
        string $numId, 
        string $tipoId, 
        string $correo, 
        string $telefono, 
        string $direccion, 
        string $fecha, 
        int $rol, 
        int $estado, 
        string $clave
    ): bool {
        // CRÍTICO CORREGIDO 2: Hashing de la contraseña antes de guardarla
        $clave_hasheada = password_hash($clave, PASSWORD_DEFAULT);

        $conexion = conectarBD();
        if (!$conexion) {
            error_log("Error de conexión al intentar registrar usuario.");
            return false;
        }

        $sql = "INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conexion->prepare($sql);

        if ($stmt === false) {
             error_log("Error al preparar la consulta de registro: " . $conexion->error);
             $conexion->close();
             return false;
        }

        // Tipo de parámetros: s(nombre), s(apellido), s(numId), s(tipoId), s(correo), s(telefono), s(direccion), s(fecha), i(rol), i(estado), s(clave_hasheada)
        // La cadena de tipos original ("ssssssssiis") es correcta, asumiendo que $rol y $estado son INT.
        $stmt->bind_param("ssssssssiis", 
            $nombre, 
            $apellido, 
            $numId, 
            $tipoId, 
            $correo, 
            $telefono, 
            $direccion, 
            $fecha, 
            $rol, 
            $estado, 
            $clave_hasheada // Usamos la clave hasheada
        );
        
        $resultado = $stmt->execute();

        if (!$resultado) {
             error_log("Error al ejecutar el registro: " . $stmt->error);
        }

        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    /**
     * Verifica si un correo electrónico ya existe en la base de datos.
     * @param string $correo Correo electrónico a verificar.
     * @return array|null Un array asociativo con los datos del usuario o null si no existe.
     */
    public static function verificarCorreo(string $correo): ?array {
        $conexion = conectarBD();
        if (!$conexion) {
             error_log("Error de conexión al intentar verificar correo.");
             return null;
        }

        // Es una buena práctica usar un alias o solo seleccionar el código o el conteo si solo se verifica existencia
        $sql = "SELECT cod_usu, con_usu FROM usuario WHERE cor_usu = ?";
        $stmt = $conexion->prepare($sql);

        if ($stmt === false) {
             error_log("Error al preparar la verificación de correo: " . $conexion->error);
             $conexion->close();
             return null;
        }
        
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        
        $stmt->close();
        $conexion->close();
        
        // Retorna los datos si existe, de lo contrario retorna null
        return $usuario; 
    }

    /**
     * Método para login de usuarios - verifica correo y contraseña.
     * @param string $correo Correo electrónico.
     * @param string $contraseña Contraseña en texto plano.
     * @return array|null Datos del usuario si las credenciales son correctas, null si no.
     */
    public static function login(string $correo, string $contraseña): ?array {
        $conexion = conectarBD();
        if (!$conexion) {
            error_log("Error de conexión al intentar login.");
            return null;
        }

        $sql = "SELECT cod_usu, nom_usu, ape_usu, cor_usu, con_usu, cod_rol, cod_est FROM usuario WHERE cor_usu = ?";
        $stmt = $conexion->prepare($sql);

        if ($stmt === false) {
            error_log("Error al preparar la consulta de login: " . $conexion->error);
            $conexion->close();
            return null;
        }

        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();

        $stmt->close();
        $conexion->close();

        // Verificar contraseña si el usuario existe
        if ($usuario && password_verify($contraseña, $usuario['con_usu'])) {
            return $usuario;
        }

        return null;
    }
}

?>
