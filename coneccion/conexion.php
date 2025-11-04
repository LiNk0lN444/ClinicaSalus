<?php
/**
 * Archivo de conexión a la base de datos
 * Ubicación: ClinicaSalus/coneccion/conexion.php
 */

/**
 * Función para conectar con la base de datos
 * @return mysqli Objeto de conexión a la BD
 */
function conectarBD() {
    // Incluir configuración si no está incluida
    if (!defined('DB_HOST')) {
        require_once dirname(__DIR__) . '/config.php';
    }

    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        error_log("Error de conexión MySQLi: " . $conn->connect_error);
        die("Conexión a la base de datos fallida. Por favor, inténtelo de nuevo más tarde.");
    }

    if (!$conn->set_charset("utf8mb4")) {
        error_log("Error al cargar el conjunto de caracteres utf8mb4: " . $conn->error);
    }

    return $conn;
}

/**
 * Clase Conexion para manejo avanzado de conexión
 */
class Conexion {
    private $host;
    private $db_name;
    private $username;
    private $password;

    public $conn;

    /**
     * Constructor: carga configuración desde config.php
     */
    public function __construct() {
        // Cargar configuración si no está definida
        if (!defined('DB_HOST')) {
            require_once dirname(__DIR__) . '/config.php';
        }

        $this->host = DB_HOST;
        $this->db_name = DB_NAME;
        $this->username = DB_USER;
        $this->password = DB_PASS;
    }

    /**
     * Establece la conexión con la base de datos usando mysqli.
     * @return mysqli Objeto de conexión a la BD.
     */
    public function conectar() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }

        $this->conn->set_charset(DB_CHARSET);
        return $this->conn;
    }
}
?>
