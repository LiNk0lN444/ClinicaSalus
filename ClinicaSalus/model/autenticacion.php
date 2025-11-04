<?php
// La ruta a 'funcion.php' debe ser correcta (se asume que contiene la función conectarBD())
// NOTA: Si este archivo está en 'model/' y funcion.php está en 'controller/', la ruta es incorrecta. 
// Asumiendo que 'funcion.php' está un nivel arriba en el directorio raíz o en una carpeta de configuración.
// Por simplicidad y consistencia, se corrige la ruta asumiendo que el modelo está en ../model/
require_once __DIR__ . "/../coneccion/conexion.php";

class Autenticacion {

    /**
     * Obtiene los datos del usuario de la base de datos por correo electrónico.
     * Usa prepared statements para prevenir inyección SQL.
     * @param string $correo Correo electrónico del usuario.
     * @return array|false Los datos del usuario o false si no se encuentra.
     */
    public static function obtenerUsuarioPorCorreo(string $correo) {
        $conexion = conectarBD();
        // Se selecciona el hash de la contraseña (con_usu) junto con otros campos necesarios.
        $sql = "SELECT cod_usu, nom_usu, cor_usu, con_usu, cod_rol, cod_est FROM usuario WHERE cor_usu = ?"; 
        $stmt = $conexion->prepare($sql);
        
        // CRÍTICO: Verificar si la preparación fue exitosa
        if ($stmt === false) {
             // En un entorno de producción, registrar el error
             error_log("Error de preparación de la consulta: " . $conexion->error);
             $conexion->close();
             return false;
        }

        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        
        $stmt->close();
        $conexion->close();
        
        return $usuario;
    }
 
    /**
     * Intenta iniciar sesión verificando el hash de la contraseña.
     * @param string $correo Correo electrónico ingresado.
     * @param string $contraseña Contraseña ingresada sin hashear.
     * @return array|false Los datos del usuario si el login es exitoso o false si falla.
     */
    public static function iniciarSesion(string $correo, string $contraseña) {
        $usuario = self::obtenerUsuarioPorCorreo($correo);
        
        // CRÍTICO: Uso de password_verify() para comparar el hash almacenado con la contraseña ingresada.
        // Asegúrate de que las contraseñas en la DB estén hasheadas usando password_hash().
        if ($usuario && password_verify($contraseña, $usuario['con_usu'])) {
            // Éxito en la verificación
            return $usuario;
        } else {
            // Falla si el usuario no existe O si la contraseña no coincide con el hash.
            return false;
        }
    }
}
?>
