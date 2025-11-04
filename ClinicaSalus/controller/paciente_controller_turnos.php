<?php
session_start(); // Inicia la sesión al principio del script

// Incluir el modelo de turnos para pacientes
require_once __DIR__ . "/../model/turno.php";

// Incluir la conexión a la base de datos
require_once __DIR__ . "/../coneccion/conexion.php";

// Encabezados para evitar la caché en peticiones POST.
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// -----------------------------------------------------------
// ## Control de Acceso y Obtención de ID de Usuario
// -----------------------------------------------------------

// Asegurarse de que el usuario está logueado y obtener su ID
if (!isset($_SESSION['cod_usu']) || !is_numeric($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
} 
// Sanitizar y asegurar que el ID de la sesión es un entero
$cod_usu_paciente = (int)$_SESSION['cod_usu'];

// -----------------------------------------------------------
// ## Manejo de Solicitudes POST (CRUD)
// -----------------------------------------------------------

if (isset($_POST['accion'])) {
    // Sanitizar la acción
    $accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Debug: Log the action and POST data
    error_log("Appointment Controller - Action: $accion, User ID: $cod_usu_paciente");
    error_log("POST data: " . print_r($_POST, true));

    switch ($accion) {
        
        case 'agregar':
            // 1. Sanitizar y validar las entradas
            $cod_ser = filter_input(INPUT_POST, 'cod_ser', FILTER_VALIDATE_INT);
            $fecha_tur = filter_input(INPUT_POST, 'fecha_tur', FILTER_SANITIZE_STRING);
            $hora_tur = filter_input(INPUT_POST, 'hora_tur', FILTER_SANITIZE_STRING);

            // Médico es opcional y se sanitiza. Si es inválido o nulo, se establece a null.
            $cod_med_input = filter_input(INPUT_POST, 'cod_med', FILTER_VALIDATE_INT);
            $cod_med = ($cod_med_input === false || $cod_med_input === null || $cod_med_input === 0) ? null : $cod_med_input;

            // 2. Validación crítica de campos obligatorios
            if ($cod_ser === false || $cod_ser === null || empty($fecha_tur) || empty($hora_tur)) {
                 header("Location: ../../view/menus/paciente_turnos.php?error=Datos_obligatorios_incompletos");
                 break;
            }

            // 3. Validar formato de fecha (YYYY-MM-DD)
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_tur)) {
                header("Location: ../view/menus/paciente_turnos.php?error=Formato_de_fecha_invalido");
                break;
            }

            // 4. Validar que la fecha no sea en el pasado
            $fecha_actual = date('Y-m-d');
            if ($fecha_tur < $fecha_actual) {
                header("Location: ../view/menus/paciente_turnos.php?error=No_se_pueden_solicitar_turnos_en_fechas_pasadas");
                break;
            }

            // 5. Validar formato de hora (HH:MM)
            if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora_tur)) {
                header("Location: ../view/menus/paciente_turnos.php?error=Formato_de_hora_invalido");
                break;
            }

            // 6. Llamada al modelo con el ID de la sesión
            $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

            if (Turno::agregar((string)$cod_ser, (string)$cod_usu_paciente, $fecha_tur, $hora_tur, $cod_med)) {
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'message' => 'Su cita fue agendada']);
                    exit;
                } else {
                    header("Location: ../../view/menus/paciente_turnos.php?mensaje=Su_cita_fue_agendada");
                }
            } else {
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'No se pudo agendar']);
                    exit;
                } else {
                    header("Location: ../../view/menus/paciente_turnos.php?error=No_se_encuentra_disponibilidad");
                }
            }
            break;

        case 'editar':
            // 1. Sanitizar y validar las entradas
            $cod_tur = filter_input(INPUT_POST, 'cod_tur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $cod_ser = filter_input(INPUT_POST, 'cod_ser', FILTER_VALIDATE_INT);
            $fecha_tur = filter_input(INPUT_POST, 'fecha_tur', FILTER_SANITIZE_STRING);
            $hora_tur = filter_input(INPUT_POST, 'hora_tur', FILTER_SANITIZE_STRING);
            $cod_med_input = filter_input(INPUT_POST, 'cod_med', FILTER_VALIDATE_INT);
            $cod_med = ($cod_med_input === false || $cod_med_input === null || $cod_med_input === 0) ? null : $cod_med_input;

            // 2. Validación crítica
            if (empty($cod_tur) || $cod_ser === false || $cod_ser === null || empty($fecha_tur) || empty($hora_tur)) {
                header("Location: ../../view/menus/paciente_turnos.php?error=Datos_de_edicion_invalidos");
                break;
            }

            // 3. Validar formato de fecha (YYYY-MM-DD)
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_tur)) {
                header("Location: ../../view/menus/paciente_turnos.php?error=Formato_de_fecha_invalido");
                break;
            }

            // 4. Validar que la fecha no sea en el pasado
            $fecha_actual = date('Y-m-d');
            if ($fecha_tur < $fecha_actual) {
                header("Location: ../../view/menus/paciente_turnos.php?error=No_se_pueden_programar_turnos_en_fechas_pasadas");
                break;
            }

            // 5. Validar formato de hora (HH:MM)
            if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora_tur)) {
                header("Location: ../../view/menus/paciente_turnos.php?error=Formato_de_hora_invalido");
                break;
            }

            // 6. Control de Autorización: Verificar que el turno pertenece al usuario logueado
            $turno_actual = Turno::obtenerPorId($cod_tur);
            if ($turno_actual && (int)$turno_actual['cod_usu'] === $cod_usu_paciente) {

                if (Turno::actualizar($cod_tur, (string)$cod_ser, $fecha_tur, $hora_tur, $cod_med)) {
                    header("Location: ../../view/menus/paciente_turnos.php?mensaje=Turno_actualizado_exitosamente");
                } else {
                    header("Location: ../../view/menus/paciente_turnos.php?error=Error_al_actualizar_turno_o_el_horario_no_esta_disponible");
                }
            } else {
                // FALLO DE AUTORIZACIÓN
                header("Location: ../../view/menus/paciente_turnos.php?error=Permiso_denegado_o_turno_no_encontrado");
            }
            break;

        case 'eliminar':
            // 1. Sanitizar el ID
            $cod_tur = filter_input(INPUT_POST, 'cod_tur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            
            if (empty($cod_tur)) {
                header("Location: ../../view/menus/paciente_turnos.php?error=ID_de_turno_invalido_para_eliminar");
                break;
            }

            // 6. Control de Autorización: Verificar que el turno pertenece al usuario logueado
            $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

            $turno_actual = Turno::obtenerPorId($cod_tur);
            // CRÍTICO: Usar comparación estricta (===) para IDs
            if ($turno_actual && (int)$turno_actual['cod_usu'] === $cod_usu_paciente) {

                if (Turno::eliminar($cod_tur)) {
                    if ($isAjax) {
                        header('Content-Type: application/json');
                        echo json_encode(['success' => true, 'message' => 'Su cita fue eliminada']);
                        exit;
                    } else {
                        header("Location: ../../view/menus/paciente_turnos.php?mensaje=Turno_eliminado_exitosamente");
                    }
                } else {
                    if ($isAjax) {
                        header('Content-Type: application/json');
                        echo json_encode(['success' => false, 'message' => 'No se pudo eliminar la cita']);
                        exit;
                    } else {
                        header("Location: ../../view/menus/paciente_turnos.php?error=Error_al_eliminar_turno");
                    }
                }
            } else {
                // FALLO DE AUTORIZACIÓN
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Permiso denegado']);
                    exit;
                } else {
                    header("Location: ../../view/menus/paciente_turnos.php?error=Permiso_denegado_o_turno_no_encontrado");
                }
            }
            break;

        default:
            header("Location: ../../view/menus/paciente_turnos.php?error=Accion_no_valida");
            break;
    }
} else {
    header("Location: ../view/menus/paciente_turnos.php");
}
exit();
?>
