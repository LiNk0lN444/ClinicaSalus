<?php
// C:/xampp/htdocs/miguel/ClinicaVitalis/app/model/TurnoMedico.php

// CRÍTICO CORREGIDO: Ruta relativa robusta.
// Asume que 'TurnoMedico.php' está en 'app/model/' y 'funcion.php' en 'app/controller/'
require_once __DIR__ . "/../coneccion/conexion.php";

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

    /**
     * Obtiene los turnos futuros (hoy y próximos días) de un médico específico.
     * @param int|string $cod_med El ID del médico.
     * @return array Un array de objetos con los turnos futuros del médico.
     */
    public function obtenerTurnosFuturos(int|string $cod_med): array {
        try {
            $today = date('Y-m-d');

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
                        t.cod_med = ? AND t.fecha_tur >= ? AND t.estado_tur = 'Pendiente'
                    ORDER BY
                        t.fecha_tur ASC, t.hora_tur ASC";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar obtenerTurnosFuturos: " . $this->conn->error);
                return [];
            }

            $stmt->bind_param($bind_type . "s", $cod_med_param, $today);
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
            error_log("Excepción en obtenerTurnosFuturos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene los pacientes asignados a un médico específico (pacientes con turnos).
     * @param int|string $cod_med El ID del médico.
     * @return array Un array de objetos con los datos de los pacientes.
     */
    public function obtenerPacientesAsignados(int|string $cod_med): array {
        try {
            // Determinar el tipo de enlace para cod_med (i para int, s para string)
            $bind_type = is_numeric($cod_med) ? "i" : "s";
            $cod_med_param = is_numeric($cod_med) ? (int)$cod_med : (string)$cod_med;

            $sql = "SELECT DISTINCT
                        u.cod_usu,
                        u.nom_usu,
                        u.ape_usu,
                        u.numId_usu,
                        u.fechaNa_usu,
                        u.gen_usu,
                        u.tel_usu,
                        u.cor_usu,
                        COUNT(t.cod_tur) as total_turnos,
                        MAX(t.fecha_tur) as ultimo_turno
                    FROM
                        usuario u
                    INNER JOIN
                        turnos t ON u.cod_usu = t.cod_usu
                    WHERE
                        t.cod_med = ? AND u.cod_rol = 2
                    GROUP BY
                        u.cod_usu, u.nom_usu, u.ape_usu, u.numId_usu, u.fechaNa_usu, u.gen_usu, u.tel_usu, u.cor_usu
                    ORDER BY
                        u.nom_usu, u.ape_usu";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar obtenerPacientesAsignados: " . $this->conn->error);
                return [];
            }

            $stmt->bind_param($bind_type, $cod_med_param);
            $stmt->execute();
            $result = $stmt->get_result();

            // Usar fetch_all con MYSQLI_ASSOC para obtener arrays asociativos
            $pacientes = $result->fetch_all(MYSQLI_ASSOC);

            $stmt->close();
            return $pacientes;

        } catch (Exception $e) {
            error_log("Excepción en obtenerPacientesAsignados: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene los detalles completos de un turno específico.
     * @param int|string $cod_tur El ID del turno.
     * @param int|string $cod_med El ID del médico (para verificar permisos).
     * @return object|null Los detalles completos del turno o null si no existe.
     */
    public function obtenerDetallesTurno(int|string $cod_tur, int|string $cod_med): ?object {
        try {
            // Determinar los tipos de enlace
            $bind_type = is_numeric($cod_tur) ? "i" : "s";
            $med_bind_type = is_numeric($cod_med) ? "i" : "s";

            $sql = "SELECT
                        t.cod_tur,
                        t.fecha_tur,
                        t.hora_tur,
                        t.estado_tur,
                        p.cod_usu,
                        p.nom_usu AS nombre_paciente,
                        p.ape_usu AS apellido_paciente,
                        p.numId_usu AS identificacion_paciente,
                        p.fechaNa_usu AS fecha_nacimiento_paciente,
                        p.gen_usu AS genero_paciente,
                        p.tel_usu AS telefono_paciente,
                        p.cor_usu AS email_paciente,
                        m.nom_usu AS nombre_medico,
                        m.ape_usu AS apellido_medico,
                        s.nom_ser AS nombre_servicio,
                        s.des_ser AS descripcion_servicio,
                        s.mod_ser AS modalidad_servicio
                    FROM
                        turnos t
                    JOIN
                        usuario p ON t.cod_usu = p.cod_usu
                    JOIN
                        usuario m ON t.cod_med = m.cod_usu
                    JOIN
                        servicios s ON t.cod_ser = s.cod_ser
                    WHERE
                        t.cod_tur = ? AND t.cod_med = ?";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar obtenerDetallesTurno: " . $this->conn->error);
                return null;
            }

            $cod_tur_param = is_numeric($cod_tur) ? (int)$cod_tur : (string)$cod_tur;
            $cod_med_param = is_numeric($cod_med) ? (int)$cod_med : (string)$cod_med;

            $stmt->bind_param($bind_type . $med_bind_type, $cod_tur_param, $cod_med_param);
            $stmt->execute();
            $result = $stmt->get_result();
            $detalles = $result->fetch_object();
            $stmt->close();

            return $detalles;

        } catch (Exception $e) {
            error_log("Excepción en obtenerDetallesTurno: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Cancela un turno específico (cambia estado a 'Cancelado').
     * @param string $cod_tur El ID del turno.
     * @param int|string $cod_med El ID del médico (para verificar permisos).
     * @return bool True si se canceló, false si no.
     */
    public function cancelarTurno(string $cod_tur, int|string $cod_med): bool {
        try {
            $sql = "UPDATE turnos SET estado_tur = 'Cancelado' WHERE cod_tur = ? AND cod_med = ?";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar cancelarTurno: " . $this->conn->error);
                return false;
            }

            $cod_tur_param = is_numeric($cod_tur) ? (int)$cod_tur : (string)$cod_tur;
            $cod_med_param = is_numeric($cod_med) ? (int)$cod_med : (string)$cod_med;

            $stmt->bind_param($this->getBindTypes($cod_tur_param, $cod_med_param), $cod_tur_param, $cod_med_param);
            $stmt->execute();
            $affected = $stmt->affected_rows;
            $stmt->close();

            return $affected > 0;

        } catch (Exception $e) {
            error_log("Excepción en cancelarTurno: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Completa un turno específico (cambia estado a 'Completado').
     * @param string $cod_tur El ID del turno.
     * @param int|string $cod_med El ID del médico (para verificar permisos).
     * @return bool True si se completó, false si no.
     */
    public function completarTurno(string $cod_tur, int|string $cod_med): bool {
        try {
            $sql = "UPDATE turnos SET estado_tur = 'Completado' WHERE cod_tur = ? AND cod_med = ?";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar completarTurno: " . $this->conn->error);
                return false;
            }

            $cod_tur_param = is_numeric($cod_tur) ? (int)$cod_tur : (string)$cod_tur;
            $cod_med_param = is_numeric($cod_med) ? (int)$cod_med : (string)$cod_med;

            $stmt->bind_param($this->getBindTypes($cod_tur_param, $cod_med_param), $cod_tur_param, $cod_med_param);
            $stmt->execute();
            $affected = $stmt->affected_rows;
            $stmt->close();

            return $affected > 0;

        } catch (Exception $e) {
            error_log("Excepción en completarTurno: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Helper para tipos de bind
     */
    private function getBindTypes($cod_tur, $cod_med): string {
        $type1 = is_numeric($cod_tur) ? "i" : "s";
        $type2 = is_numeric($cod_med) ? "i" : "s";
        return $type1 . $type2;
    }

    /**
     * Getter para la conexión
     */
    public function getConn() {
        return $this->conn;
    }
}
