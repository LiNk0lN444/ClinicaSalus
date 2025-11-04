<?php
// Script to import database
require_once 'config.php';
require_once 'coneccion/conexion.php';

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Drop and create database
    $conn->query("DROP DATABASE IF EXISTS " . DB_NAME);
    $conn->query("CREATE DATABASE " . DB_NAME);
    $conn->select_db(DB_NAME);
    echo "Database dropped, created and selected.\n";

    // Read SQL file and remove CREATE DATABASE
    $sql = file_get_contents('ClinicaSalus.sql');
    $sql = preg_replace('/^CREATE DATABASE.*$/m', '', $sql);
    $sql = preg_replace('/^USE.*$/m', '', $sql);

    // Split into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    // Execute each statement
    foreach ($statements as $statement) {
        $statement = preg_replace('/--.*$/m', '', $statement); // Remove comments
        $statement = trim($statement);
        if (!empty($statement)) {
            if ($conn->query($statement) === TRUE) {
                echo "Executed: " . substr($statement, 0, 50) . "...\n";
            } else {
                echo "Error executing: " . $conn->error . "\n";
            }
        }
    }
    echo "Database imported successfully!";

    $conn->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
