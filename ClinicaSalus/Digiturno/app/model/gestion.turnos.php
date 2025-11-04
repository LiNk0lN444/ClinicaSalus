<?php
// CRÍTICO: Corregir la ruta. Reemplazar la ruta absoluta de XAMPP con una ruta relativa.
// Se asume que 'funcion.php' está en el directorio 'controller' y este archivo en 'model'.
require_once "../controller/funcion.php";

class Turno {

    /**
     * Genera un nuevo código de turno incremental (ej. T001, T002).
     * @return string Nuevo código de turno.
     */
    private static function generarCodigoTurno(): string {
        $conexion = conectarBD();
        
        // CRÍTICO: Usar prepared statements incluso para consultas simples para consistencia, 
        // aunque esta consulta específica no es vulnerable a SQLi.
        $query = "SELECT MAX(cod_tur) AS max_cod FROM turnos WHERE cod_tur LIKE 'T%'";
        $resultado = $conexion->query($query);
        
        if ($resultado === false) {
             error_log("Error al obtener MAX(cod_tur): " . $conexion->error);
             $conexion->close();
             // Si falla, se podría intentar un código fijo o lanzar una excepción. 
             return 'T000'; // Fallback seguro (aunque podría ser T001 si la tabla está vacía)
        }
        
        $fila = $resultado->fetch_assoc();
        $max_cod = $fila['max_cod'];

        if ($max_cod) {
            $numero = (int) substr($max_cod, 1);
            $numero++;
            $nuevo_cod = 'T' . str_pad($numero, 3, '0', STR_PAD_LEFT);
        } else {
            $nuevo_cod = 'T001';
        }
        $conexion->close();
        return $nuevo_cod;
    }

    // --- READ Operations ---

    /**
     * Lista todos los turnos con opciones de filtrado.
     * @param string|null $busqueda Texto para buscar en varios campos.
     * @param int|null $filtro_servicio ID del servicio.
     * @param int|null $filtro_usuario ID del paciente.
     * @param string|null $filtro_fecha Fecha del turno (YYYY-MM-DD).
     * @param int|null $filtro_medico ID del médico.
     * @return array Lista de turnos.
     */
    public static function listar(string $busqueda = null, int $filtro_servicio = null, int $filtro_usuario = null, string $filtro_fecha = null, int $filtro_medico = null): array {
        $conexion = conectarBD();
        $turnos = [];
        $query = "SELECT t.cod_tur, t.fecha_tur, t.hora_tur,
                         s.nom_ser, u_paciente.nom_usu AS nom_paciente, u_paciente.ape_usu AS ape_paciente,
                         u_medico.nom_usu AS nom_medico, u_medico.ape_usu AS ape_medico,
                         t.cod_ser, t.cod_usu, t.cod_med
                 FROM turnos t
                 JOIN servicios s ON t.cod_ser = s.cod_ser
                 JOIN usuario u_paciente ON t.cod_usu = u_paciente.cod_usu
                 LEFT JOIN usuario u_medico ON t.cod_med = u_medico.cod_usu";

        $condiciones = [];
        $parametros = [];
        $tipos = "";
        
        // Manejo de la búsqueda
        if ($busqueda) {
            $condiciones[] = "(t.cod_tur LIKE ? OR s.nom_ser LIKE ? OR u_paciente.nom_usu LIKE ? OR u_paciente.ape_usu LIKE ? OR u_medico.nom_usu LIKE ? OR u_medico.ape_usu LIKE ?)";
            $like_busqueda = "%" . $busqueda . "%";
            // Repetir el parámetro 6 veces
            for ($i = 0; $i < 6; $i++) {
                $parametros[] = $like_busqueda;
            }
            $tipos .= "ssssss";
        }
        
        // Manejo de filtros
        if ($filtro_servicio) {
            $condiciones[] = "t.cod_ser = ?";
            $parametros[] = $filtro_servicio;
            $tipos .= "i";
        }
        if ($filtro_usuario) {
            $condiciones[] = "t.cod_usu = ?";
            $parametros[] = $filtro_usuario;
            $tipos .= "i";
        }
        if ($filtro_fecha) {
            $condiciones[] = "t.fecha_tur = ?";
            $parametros[] = $filtro_fecha;
            $tipos .= "s";
        }
        if ($filtro_medico) {
            $condiciones[] = "t.cod_med = ?";
            $parametros[] = $filtro_medico;
            $tipos .= "i";
        }

        if (!empty($condiciones)) {
            $query .= " WHERE " . implode(" AND ", $condiciones);
        }

        $query .= " ORDER BY t.fecha_tur DESC, t.hora_tur ASC";

        $stmt = $conexion->prepare($query);

        if ($stmt === false) {
             error_log("Error de preparación en listar turnos: " . $conexion->error);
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
            $turnos[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $turnos;
    }

    /**
     * Obtiene un turno específico por su código.
     * @param string $cod_tur Código del turno.
     * @return array|null Datos del turno o null si no se encuentra.
     */
    public static function obtenerPorId(string $cod_tur): ?array {
        $conexion = conectarBD();
        $query = "SELECT t.cod_tur, t.fecha_tur, t.hora_tur, t.cod_ser, t.cod_usu, t.cod_med,
                         s.nom_ser, u_paciente.nom_usu AS nom_paciente, u_paciente.ape_usu AS ape_paciente,
                         u_medico.nom_usu AS nom_medico, u_medico.ape_usu AS ape_medico
                 FROM turnos t
                 JOIN servicios s ON t.cod_ser = s.cod_ser
                 JOIN usuario u_paciente ON t.cod_usu = u_paciente.cod_usu
                 LEFT JOIN usuario u_medico ON t.cod_med = u_medico.cod_usu
                 WHERE t.cod_tur = ?";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) {
             error_log("Error de preparación en obtenerPorId turno: " . $conexion->error);
             $conexion->close();
             return null;
        }
        
        $stmt->bind_param("s", $cod_tur);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $turno = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $turno ?: null;
    }

    // --- CREATE Operation ---

    /**
     * Agrega un nuevo turno, verificando la disponibilidad del paciente y del médico.
     * @param int $cod_ser Código del servicio.
     * @param int $cod_usu Código del paciente.
     * @param int|null $cod_med Código del médico (puede ser null).
     * @param string $fecha_tur Fecha del turno (YYYY-MM-DD).
     * @param string $hora_tur Hora del turno (HH:MM:SS).
     * @return bool True si se agregó, false si no hay disponibilidad o hubo error.
     */
    public static function agregar(int $cod_ser, int $cod_usu, ?int $cod_med, string $fecha_tur, string $hora_tur): bool {
        $conexion = conectarBD();
        $cod_tur = self::generarCodigoTurno();
        $success = false; // Variable de control de éxito

        // 1. Verificar si el paciente ya tiene un turno en esa fecha y hora
        $queryVerificar = "SELECT COUNT(*) FROM turnos WHERE cod_usu = ? AND fecha_tur = ? AND hora_tur = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        if ($stmtVerificar === false) { 
             error_log("Error de preparación de verificación paciente: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificar->bind_param("iss", $cod_usu, $fecha_tur, $hora_tur);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false; // Paciente no disponible
        }
        
        // 2. Verificar si el médico ya tiene un turno en esa fecha y hora
        if ($cod_med !== null) {
            $queryVerificarMedico = "SELECT COUNT(*) FROM turnos WHERE cod_med = ? AND fecha_tur = ? AND hora_tur = ?";
            $stmtVerificarMedico = $conexion->prepare($queryVerificarMedico);
             if ($stmtVerificarMedico === false) { 
                 error_log("Error de preparación de verificación médico: " . $conexion->error); 
                 $conexion->close(); 
                 return false;
            }
            $stmtVerificarMedico->bind_param("iss", $cod_med, $fecha_tur, $hora_tur);
            $stmtVerificarMedico->execute();
            $stmtVerificarMedico->bind_result($countMedico);
            $stmtVerificarMedico->fetch();
            $stmtVerificarMedico->close();

            if ($countMedico > 0) {
                $conexion->close();
                return false; // Médico no disponible
            }
        }

        // 3. Insertar el turno
        $query = "INSERT INTO turnos (cod_tur, cod_ser, cod_usu, cod_med, fecha_tur, hora_tur) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) { 
             error_log("Error de preparación de inserción en agregar turno: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        
        // CRÍTICO: El bind_param debe manejar correctamente el valor NULL para cod_med (tipo 'i' para int).
        // En MySQLi, para pasar un valor NULL en bind_param, la variable debe ser NULL y el tipo debe ser el de la columna (i).
        // Si el valor es null, la librería lo maneja correctamente para una columna INT NULLABLE.
        $stmt->bind_param("siiiss", $cod_tur, $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur);
        
        $success = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $success;
    }

    // --- UPDATE Operation ---

    /**
     * Edita un turno existente, verificando la disponibilidad del paciente y del médico.
     * @param string $cod_tur Código del turno a editar.
     * @param int $cod_ser Código del servicio.
     * @param int $cod_usu Código del paciente.
     * @param int|null $cod_med Código del médico (puede ser null).
     * @param string $fecha_tur Nueva fecha del turno (YYYY-MM-DD).
     * @param string $hora_tur Nueva hora del turno (HH:MM:SS).
     * @return bool True si se editó, false si no hay disponibilidad o hubo error.
     */
    public static function editar(string $cod_tur, int $cod_ser, int $cod_usu, ?int $cod_med, string $fecha_tur, string $hora_tur): bool {
        $conexion = conectarBD();

        // 1. Verificar si la nueva combinación de usuario, fecha y hora ya existe en OTRO turno
        $queryVerificarUsuario = "SELECT COUNT(*) FROM turnos WHERE cod_usu = ? AND fecha_tur = ? AND hora_tur = ? AND cod_tur != ?";
        $stmtVerificarUsuario = $conexion->prepare($queryVerificarUsuario);
        if ($stmtVerificarUsuario === false) { 
             error_log("Error de preparación de verificación usuario en editar: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        $stmtVerificarUsuario->bind_param("isss", $cod_usu, $fecha_tur, $hora_tur, $cod_tur);
        $stmtVerificarUsuario->execute();
        $stmtVerificarUsuario->bind_result($countUsuario);
        $stmtVerificarUsuario->fetch();
        $stmtVerificarUsuario->close();
 
        if ($countUsuario > 0) {
            $conexion->close();
            return false; // Paciente no disponible
        }

        // 2. Verificar si la nueva combinación de médico, fecha y hora ya existe en OTRO turno
        if ($cod_med !== null) {
            $queryVerificarMedico = "SELECT COUNT(*) FROM turnos WHERE cod_med = ? AND fecha_tur = ? AND hora_tur = ? AND cod_tur != ?";
            $stmtVerificarMedico = $conexion->prepare($queryVerificarMedico);
            if ($stmtVerificarMedico === false) { 
                 error_log("Error de preparación de verificación médico en editar: " . $conexion->error); 
                 $conexion->close(); 
                 return false;
            }
            $stmtVerificarMedico->bind_param("isss", $cod_med, $fecha_tur, $hora_tur, $cod_tur);
            $stmtVerificarMedico->execute();
            $stmtVerificarMedico->bind_result($countMedico);
            $stmtVerificarMedico->fetch();
            $stmtVerificarMedico->close();

            if ($countMedico > 0) {
                $conexion->close();
                return false; // Médico no disponible
            }
        }
        
        // 3. Actualizar el turno
        $query = "UPDATE turnos SET cod_ser = ?, cod_usu = ?, cod_med = ?, fecha_tur = ?, hora_tur = ? WHERE cod_tur = ?";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) { 
             error_log("Error de preparación de actualización en editar turno: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        
        // CRÍTICO: Se utiliza el tipo 'i' para cod_med, incluso si es null (MySQLi lo soporta para columnas NULLABLE)
        $stmt->bind_param("iiisss", $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur, $cod_tur); 
        
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- DELETE Operation ---

    /**
     * Elimina un turno específico.
     * @param string $cod_tur Código del turno a eliminar.
     * @return bool True si se eliminó, false si hubo error.
     */
    public static function eliminar(string $cod_tur): bool {
        $conexion = conectarBD();
        $query = "DELETE FROM turnos WHERE cod_tur = ?";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) { 
             error_log("Error de preparación de eliminación en eliminar turno: " . $conexion->error); 
             $conexion->close(); 
             return false;
        }
        
        $stmt->bind_param("s", $cod_tur);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- AUXILIAR Operations ---
    
    /**
     * Lista solo a los usuarios con rol de Médico (cod_rol = 11).
     * @return array Lista de médicos.
     */
    public static function listarMedicos(): array {
        $conexion = conectarBD();
        $medicos = [];
        // Se asume cod_rol = 11 para Médico
        $ROL_MEDICO = 11; 
        
        $query = "SELECT cod_usu, nom_usu, ape_usu FROM usuario WHERE cod_rol = ? ORDER BY nom_usu, ape_usu";
        $stmt = $conexion->prepare($query);
        
        if ($stmt === false) {
             error_log("Error de preparación en listar médicos: " . $conexion->error);
             $conexion->close();
             return [];
        }
        
        $stmt->bind_param("i", $ROL_MEDICO);
        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($fila = $resultado->fetch_assoc()) {
            $medicos[] = $fila;
        }
        $stmt->close();
        $conexion->close();
        return $medicos;
    }
}
?>