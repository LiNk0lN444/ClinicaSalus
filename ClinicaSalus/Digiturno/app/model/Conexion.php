<?php
// Conexion.php (Ruta asumida: app/model/Conexion.php)

class Conexion {
    // --- Configuración de la Base de Datos ---
    // ¡DEBES CAMBIAR ESTOS VALORES!
    private $host = 'localhost';
    private $db_name = 'nombre_de_tu_base_de_datos'; // Ejemplo: 'clinica_vitalis'
    private $username = 'root';                      // Usuario por defecto de XAMPP
    private $password = '';                          // Contraseña por defecto de XAMPP
    
    public $conn;

    /**
     * Establece la conexión con la base de datos usando PDO.
     * @return PDO Objeto de conexión a la BD.
     * @throws Exception Si la conexión falla.
     */
    public function conectar() {
        $this->conn = null;
        
        // El bloque try-catch ayuda a manejar errores de conexión de manera limpia.
        try {
            // Data Source Name (DSN) para MySQL
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name;
            
            // Creación de la instancia PDO
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Configurar PDO para reportar errores de manera excepcional (ideal para desarrollo/debugging)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Forzar el uso de codificación UTF-8 para manejar acentos y caracteres especiales
            $this->conn->exec("set names utf8");
            
        } catch(PDOException $exception) {
            // Si la conexión falla, lanzamos una excepción para que el controlador la capture.
            // En un entorno de producción, nunca se debería mostrar $exception->getMessage() al usuario.
            throw new Exception("Error de conexión a la base de datos: " . $exception->getMessage()); 
        }
        
        return $this->conn;
    }
}
?>