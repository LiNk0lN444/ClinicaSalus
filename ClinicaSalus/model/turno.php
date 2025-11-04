<?php
// CRÍTICO: Corregir la ruta. Usar ruta relativa desde el directorio actual
require_once __DIR__ . "/../coneccion/conexion.php";

class Turno {

    /**
     * Genera un código de turno único alfanumérico de 4 caracteres.
     * @param mysqli $conn La conexión a la base de datos.
     * @return string|false Un código de turno único o false si no se pudo generar.
     */
    private static function generarCodTurUnico(mysqli $conn): string|false {
        $maxAttempts = 50; // Aumentado el número de intentos
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charLength = strlen($characters) - 1;

        for ($i = 0; $i < $maxAttempts; $i++) {
            $cod_tur_candidato = '';
            for ($j = 0; $j < 4; $j++) {
                $cod_tur_candidato .= $characters[random_int(0, $charLength)];
            }

            // Verificar si el código ya existe en la base de datos
            $stmt = $conn->prepare("SELECT cod_tur FROM turnos WHERE cod_tur = ?");
            if ($stmt === false) {
                error_log("Error al preparar la verificación de cod_tur: " . $conn->error);
                return false;
            }
            $stmt->bind_param("s", $cod_tur_candidato);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                $stmt->close();
                return $cod_tur_candidato; // Es único, lo devolvemos
            }
            $stmt->close();
        }

        // Si no se pudo generar un código único después de muchos intentos,
        // intentar con un código basado en timestamp como último recurso
        $timestamp = substr(time(), -4);
        $cod_tur_candidato = $timestamp;

        $stmt = $conn->prepare("SELECT cod_tur FROM turnos WHERE cod_tur = ?");
        if ($stmt === false) {
            error_log("Error al preparar verificación de timestamp: " . $conn->error);
            return false;
        }
        $stmt->bind_param("s", $cod_tur_candidato);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $stmt->close();
            return $cod_tur_candidato;
        }

        $stmt->close();
        error_log("No se pudo generar un cod_tur único después de $maxAttempts intentos.");
        return false;
    }

    /**
     * Verifica la disponibilidad del médico para una fecha y hora específicas.
     * @param mysqli $conn La conexión a la base de datos.
     * @param int|string|null $cod_med El código del médico. (Puede ser int o string si la DB lo usa como tal)
     * @param string $fecha_tur La fecha del turno (YYYY-MM-DD).
     * @param string $hora_tur La hora del turno (HH:MM:SS).
     * @param string|null $cod_tur_excluir Código de turno a excluir (para actualizaciones).
     * @return bool True si el médico está disponible, false en caso contrario o error.
     */
    private static function verificarDisponibilidadMedico(mysqli $conn, int|string|null $cod_med, string $fecha_tur, string $hora_tur, string $cod_tur_excluir = null): bool {
        if ($cod_med === null) {
            return true; // No hay médico asignado, se considera disponible
        }

        $sql = "SELECT COUNT(*) FROM turnos WHERE cod_med = ? AND fecha_tur = ? AND hora_tur = ?";
        
        // Si estamos actualizando un turno, debemos excluirlo
        $is_update = $cod_tur_excluir !== null;
        if ($is_update) {
            $sql .= " AND cod_tur != ?";
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar la verificación de disponibilidad: " . $conn->error);
            return false;
        }
        
        // Asumiendo que cod_med es INT (i) o string (s) basado en el contexto. 
        // Usaremos 'i' para int, que es lo más común para IDs.
        $tipo_cod_med = is_numeric($cod_med) ? 'i' : 's'; 

        if ($is_update) {
            // Tipos: (cod_med), (fecha), (hora), (cod_tur)
            $stmt->bind_param($tipo_cod_med . "sss", $cod_med, $fecha_tur, $hora_tur, $cod_tur_excluir);
        } else {
            // Tipos: (cod_med), (fecha), (hora)
            $stmt->bind_param($tipo_cod_med . "ss", $cod_med, $fecha_tur, $hora_tur);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_row();
        
        $stmt->close();
        // Si el contador es 0, el médico está disponible.
        return $row[0] == 0; 
    }

    // --- CREATE Operation ---

    /**
     * Agrega un nuevo turno, verificando la disponibilidad del médico.
     * @param string $cod_ser Código del servicio.
     * @param string $cod_usu Código del paciente.
     * @param string $fecha_tur Fecha del turno (YYYY-MM-DD).
     * @param string $hora_tur Hora del turno (HH:MM:SS).
     * @param int|string|null $cod_med Código del médico (puede ser null).
     * @return bool True si se agregó, false si no hubo disponibilidad o error.
     */
    public static function agregar(string $cod_ser, string $cod_usu, string $fecha_tur, string $hora_tur, int|string|null $cod_med): bool {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al agregar turno.");
            return false;
        }

        // 1. Verificar disponibilidad del médico
        if (!self::verificarDisponibilidadMedico($conn, $cod_med, $fecha_tur, $hora_tur)) {
            $conn->close();
            return false; // Médico no disponible
        }

        // 2. Generar un nuevo cod_tur único
        $cod_tur = self::generarCodTurUnico($conn);
        if ($cod_tur === false) {
            $conn->close();
            return false; // Fallo en generación de código
        }
        
        $sql = "INSERT INTO turnos (cod_tur, cod_ser, cod_usu, fecha_tur, hora_tur, cod_med) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar agregar turno: " . $conn->error);
            $conn->close();
            return false;
        }

        // CORREGIDO: Ahora incluimos cod_tur en el INSERT
        // Tipos: cod_tur(s), cod_ser(s), cod_usu(s), fecha_tur(s), hora_tur(s), cod_med(i o s)
        $tipo_cod_med = is_numeric($cod_med) ? 'i' : 's';

        // La cadena de tipos debe ser: "sssss" + $tipo_cod_med
        $stmt->bind_param("sssss" . $tipo_cod_med, $cod_tur, $cod_ser, $cod_usu, $fecha_tur, $hora_tur, $cod_med);
        
        $result = $stmt->execute();
        
        if (!$result) {
            error_log("Error al ejecutar agregar turno: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return $result;
    }

    // --- READ Operations ---

    /**
     * Lista los turnos de un paciente específico, con filtros de búsqueda, servicio y fecha.
     * @param string|null $busqueda Texto a buscar en cod_tur o nom_ser.
     * @param string|null $filtro_servicio Código del servicio.
     * @param string $cod_usu_paciente Código del paciente logueado.
     * @param string|null $filtro_fecha Fecha del turno (YYYY-MM-DD).
     * @return array Lista de turnos.
     */
    public static function listar(string $busqueda = null, string $filtro_servicio = null, string $cod_usu_paciente, string $filtro_fecha = null): array {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión a la base de datos en Turno::listar");
            return [];
        }

        $sql = "SELECT t.*, s.nom_ser, 
                       COALESCE(u_med.nom_usu, 'No Asignado') AS nom_med, 
                       COALESCE(u_med.ape_usu, '') AS ape_med
                FROM turnos t
                INNER JOIN servicios s ON t.cod_ser = s.cod_ser
                LEFT JOIN usuario u_med ON t.cod_med = u_med.cod_usu
                WHERE t.cod_usu = ? "; // Condición inicial

        $params = [$cod_usu_paciente];
        $types = "s"; 

        if ($busqueda) {
            $sql .= " AND (t.cod_tur LIKE ? OR s.nom_ser LIKE ?) ";
            $like_busqueda = "%" . $busqueda . "%";
            $params[] = $like_busqueda;
            $params[] = $like_busqueda;
            $types .= "ss";
        }

        if ($filtro_servicio) {
            $sql .= " AND t.cod_ser = ? ";
            $params[] = $filtro_servicio;
            $types .= "s";
        }

        if ($filtro_fecha) {
            $sql .= " AND t.fecha_tur = ? ";
            $params[] = $filtro_fecha;
            $types .= "s";
        }
        
        $sql .= " ORDER BY t.fecha_tur DESC, t.hora_tur ASC";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar la consulta listar turnos: " . $conn->error);
            $conn->close();
            return [];
        }

        // Enlazar parámetros dinámicamente
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $turnos = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();
        $conn->close();
        return $turnos;
    }

    /**
     * Obtiene un turno por su código ID.
     * @param string $cod_tur Código del turno.
     * @return array|null Datos del turno o null si no se encuentra.
     */
    public static function obtenerPorId(string $cod_tur): ?array {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al obtener turno por ID.");
            return null;
        }

        $sql = "SELECT t.*, s.nom_ser, 
                       COALESCE(u_med.nom_usu, 'No Asignado') AS nom_med, 
                       COALESCE(u_med.ape_usu, '') AS ape_med
                FROM turnos t
                INNER JOIN servicios s ON t.cod_ser = s.cod_ser
                LEFT JOIN usuario u_med ON t.cod_med = u_med.cod_usu
                WHERE t.cod_tur = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar obtener turno por ID: " . $conn->error);
            $conn->close();
            return null;
        }
        $stmt->bind_param("s", $cod_tur);
        $stmt->execute();
        $result = $stmt->get_result();
        $turno = $result->fetch_assoc();

        $stmt->close();
        $conn->close();
        return $turno;
    }

    // --- UPDATE Operation ---

    /**
     * Actualiza un turno existente, verificando la disponibilidad del médico.
     * @param string $cod_tur Código del turno a actualizar.
     * @param string $cod_ser Código del servicio.
     * @param string $fecha_tur Nueva fecha del turno (YYYY-MM-DD).
     * @param string $hora_tur Nueva hora del turno (HH:MM:SS).
     * @param int|string|null $cod_med Código del médico (puede ser null).
     * @return bool True si se actualizó, false si no hubo disponibilidad o error.
     */
    public static function actualizar(string $cod_tur, string $cod_ser, string $fecha_tur, string $hora_tur, int|string|null $cod_med): bool {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al actualizar turno.");
            return false;
        }

        // 1. Verificar disponibilidad del médico, excluyendo el turno actual
        if (!self::verificarDisponibilidadMedico($conn, $cod_med, $fecha_tur, $hora_tur, $cod_tur)) {
            $conn->close();
            return false; // Médico no disponible
        }

        $sql = "UPDATE turnos SET cod_ser = ?, fecha_tur = ?, hora_tur = ?, cod_med = ? WHERE cod_tur = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar actualizar turno: " . $conn->error);
            $conn->close();
            return false;
        }
        
        // CRÍTICO CORREGIDO: La cadena de tipos debe coincidir.
        // Asumo: cod_ser(s), fecha_tur(s), hora_tur(s), cod_med(i o s), cod_tur(s)
        $tipo_cod_med = is_numeric($cod_med) ? 'i' : 's';
        
        $stmt->bind_param("sss" . $tipo_cod_med . "s", $cod_ser, $fecha_tur, $hora_tur, $cod_med, $cod_tur);
        $result = $stmt->execute();

        if (!$result) {
            error_log("Error al ejecutar actualizar turno: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return $result;
    }

    // --- DELETE Operation ---

    /**
     * Elimina un turno.
     * @param string $cod_tur Código del turno a eliminar.
     * @return bool True si se eliminó, false si hubo error.
     */
    public static function eliminar(string $cod_tur): bool {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al eliminar turno.");
            return false;
        }

        $sql = "DELETE FROM turnos WHERE cod_tur = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar eliminar turno: " . $conn->error);
            $conn->close();
            return false;
        }
        $stmt->bind_param("s", $cod_tur);
        $result = $stmt->execute();

        if (!$result) {
            error_log("Error al ejecutar eliminar turno: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return $result;
    }

    // --- AUXILIARY Operation ---

    /**
     * Lista todos los usuarios que tienen el rol de médico (cod_rol = 11).
     * @return array Lista de médicos.
     */
    public static function listarMedicos(): array {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión a la base de datos en Turno::listarMedicos");
            return [];
        }
        
        // Usar constante definida en config.php
        $ROL_MEDICO = defined('ROL_MEDICO') ? ROL_MEDICO : 3;
        $sql = "SELECT cod_usu, nom_usu, ape_usu FROM usuario WHERE cod_rol = ? ORDER BY ape_usu, nom_usu";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
             error_log("Error al preparar listar médicos: " . $conn->error);
             $conn->close();
             return [];
        }
        
        $stmt->bind_param("i", $ROL_MEDICO);
        $stmt->execute();
        $result = $stmt->get_result();

        $medicos = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();
        $conn->close();
        return $medicos;
    }
}
