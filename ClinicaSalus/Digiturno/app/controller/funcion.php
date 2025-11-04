<?php
/**

 
 * @return mysqli R

 */
function conectarBD() {

    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', ''); 
    define('DB_NAME', 'Clinica_Salus');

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


?>