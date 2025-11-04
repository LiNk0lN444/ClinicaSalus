<?php
// C:/xampp/htdocs/miguel/ClinicaVitalis/app/model/TurnoMedico.php

// CRÍTICO CORREGIDO: Ruta relativa robusta.
// Asume que 'TurnoMedico.php' está en 'app/model/' y 'funcion.php' en 'app/controller/'
require_once "../controller/funcion.php";

class TurnoMedico {
    private mysqli $conn; // Tipificación estricta para la conexión

    /**
     * Constructor: Establece la conexión a la base de datos.
     * @throws Exception Si la conexión falla.
     */
    public function __construct() {
        // Asumiendo que conectarBD() devuelve una instancia de mysqli
        $conexion = conectarBD(); 
        
        // Verifica que la conexión sea válida y del tipo esperado
        if (!$conexion instanceof mysqli || $conexion->connect_error) {
            error_log("Error: No se pudo establecer la conexión a la base de datos MySQLi en TurnoMedico. Error: " . ($conexion->connect_error ?? 'Desconocido'));
            // Lanza una excepción en lugar de usar die() para permitir que el código superior lo maneje.
            throw new Exception("Error interno del servidor: Fallo en la conexión a la DB.");
        }
        $this->conn = $conexion;
    }

    /**
     * Destructor: Cierra la conexión a la base de datos cuando el objeto es destruido.
     */
    public function __destruct() {
        if (isset($this->conn) && $this->conn instanceof mysqli && !$this->conn->connect_error) {
            $this->conn->close();
        }
    }

    /**
     * Obtiene la próxima cita pendiente (fecha y hora futura) para un médico específico.
     * @param int|string $cod_med El ID del médico (cod_usu).
     * @return object|null La próxima cita como objeto stdClass o null si no hay.
     */
    public function obtenerProximaCita(int|string $cod_med): ?object {
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Determinar el tipo de enlace para cod_med (i para int, s para string)
            $bind_type = is_numeric($cod_med) ? "is" : "ss";
            $cod_med_param = is_numeric($cod_med) ? (int)$cod_med : (string)$cod_med;
            
            $sql = "SELECT
                        t.cod_tur,
                        t.fecha_tur,
                        t.hora_tur,
                        p.nom_usu AS nombre_paciente,
                        p.ape_usu AS apellido_paciente,
                        s.nom_ser AS nombre_servicio
                    FROM
                        turnos t
                    JOIN
                        usuario p ON t.cod_usu = p.cod_usu
                    JOIN
                        servicios s ON t.cod_ser = s.cod_ser
                    WHERE
                        t.cod_med = ?
                        AND CONCAT(t.fecha_tur, ' ', t.hora_tur) >= ?
                    ORDER BY
                        t.fecha_tur ASC, t.hora_tur ASC
                    LIMIT 1";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar obtenerProximaCita: " . $this->conn->error);
                return null;
            }

            // Usar el parámetro tipificado dinámicamente
            $stmt->bind_param($bind_type, $cod_med_param, $currentDateTime);
            $stmt->execute();
            $result = $stmt->get_result();
            $proximaCita = $result->fetch_object();
            $stmt->close();
            
            return $proximaCita;

        } catch (Exception $e) {
            error_log("Excepción en obtenerProximaCita: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtiene el total de citas para el día actual de un médico específico.
     * @param int|string $cod_med El ID del médico.
     * @return int El número total de citas para hoy.
     */
    public function getTotalCitasHoy(int|string $cod_med): int {
        try {
            $today = date('Y-m-d'); // Fecha actual en formato 'YYYY-MM-DD'

            // Determinar el tipo de enlace para cod_med (i para int, s para string)
            $bind_type = is_numeric($cod_med) ? "is" : "ss";
            $cod_med_param = is_numeric($cod_med) ? (int)$cod_med : (string)$cod_med;
            
            $sql = "SELECT COUNT(*) AS total_citas
                    FROM turnos
                    WHERE cod_med = ? AND fecha_tur = ?";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar getTotalCitasHoy: " . $this->conn->error);
                return 0;
            }

            // Usar el parámetro tipificado dinámicamente
            $stmt->bind_param($bind_type, $cod_med_param, $today); 
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_object();
            $stmt->close();

            // Castear a entero para asegurar el tipo de retorno
            return $row ? (int)$row->total_citas : 0; 

        } catch (Exception $e) {
            error_log("Excepción en getTotalCitasHoy: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtiene todos los turnos de un médico específico.
     * @param int|string $cod_med El ID del médico.
     * @return array Un array de objetos con todos los turnos del médico.
     */
    public function obtenerTodosLosTurnos(int|string $cod_med): array {
        try {
            // Determinar el tipo de enlace para cod_med (i para int, s para string)
            $bind_type = is_numeric($cod_med) ? "i" : "s";
            $cod_med_param = is_numeric($cod_med) ? (int)$cod_med : (string)$cod_med;

            $sql = "SELECT
                        t.cod_tur,
                        t.fecha_tur,
                        t.hora_tur,
                        p.nom_usu AS nombre_paciente,
                        p.ape_usu AS apellido_paciente,
                        s.nom_ser AS nombre_servicio
                    FROM
                        turnos t
                    JOIN
                        usuario p ON t.cod_usu = p.cod_usu
                    JOIN
                        servicios s ON t.cod_ser = s.cod_ser
                    WHERE
                        t.cod_med = ?
                    ORDER BY
                        t.fecha_tur DESC, t.hora_tur DESC";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar obtenerTodosLosTurnos: " . $this->conn->error);
                return [];
            }

            $stmt->bind_param($bind_type, $cod_med_param);
            $stmt->execute();
            $result = $stmt->get_result();

            // Usar fetch_all con MYSQLI_ASSOC y convertir a objeto para mantener consistencia con fetch_object
            $turnos = [];
            while ($row = $result->fetch_object()) {
                 $turnos[] = $row;
            }
            
            $stmt->close();
            return $turnos;

        } catch (Exception $e) {
            error_log("Excepción en obtenerTodosLosTurnos: " . $e->getMessage());
            return [];
        }
    }
}