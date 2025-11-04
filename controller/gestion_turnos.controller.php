<?php
session_start(); 
require_once "../model/gestion.turnos.php"; 

// Encabezados para evitar la caché, lo cual es útil en controladores de redirección.
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// -----------------------------------------------------------
// ## Manejo de Solicitudes POST (CRUD)
// -----------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Si la acción no está definida, redirigir.
    if (!isset($_POST['accion'])) {
        header("Location: ../view/gestion/turnos.php?error=no_se_especifico_accion");
        exit();
    }
    
    // Limpieza y manejo de la acción
    $accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    switch ($accion) {
        
        case 'agregar':
            // 1. Sanitizar y validar las entradas
            $cod_ser = filter_input(INPUT_POST, 'cod_ser', FILTER_VALIDATE_INT);
            $cod_usu = filter_input(INPUT_POST, 'cod_usu', FILTER_VALIDATE_INT); // ID del Paciente
            $fecha_tur = filter_input(INPUT_POST, 'fecha_tur', FILTER_SANITIZE_STRING); // YYYY-MM-DD
            $hora_tur = filter_input(INPUT_POST, 'hora_tur', FILTER_SANITIZE_STRING);   // HH:MM:SS

            // El médico (cod_med) es opcional. Lo sanitizamos, pero puede ser NULL.
            $cod_med_input = filter_input(INPUT_POST, 'cod_med', FILTER_VALIDATE_INT);
            $cod_med = ($cod_med_input === false || $cod_med_input === null) ? null : $cod_med_input; 

            // 2. Validación crítica de campos obligatorios
            if ($cod_ser === false || $cod_usu === false || empty($fecha_tur) || empty($hora_tur)) {
                 header("Location: ../view/gestion/turnos.php?error=Faltan_datos_obligatorios_para_agregar_turno");
                 break;
            }

            // 3. Llamar al método del modelo
            if (Turno::agregar($cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur)) { 
                header("Location: ../view/gestion/turnos.php?mensaje=turno_agregado");
            } else {
                header("Location: ../view/gestion/turnos.php?error=Error_al_agregar_el_turno_o_ya_existe_un_conflicto_de_horario");
            }
            break;

        case 'editar':
            // 1. Sanitizar y validar las entradas
            $cod_tur = filter_input(INPUT_POST, 'cod_tur', FILTER_SANITIZE_FULL_SPECIAL_CHARS); // Es un CHAR(4) o VARCHAR
            $cod_ser = filter_input(INPUT_POST, 'cod_ser', FILTER_VALIDATE_INT);
            $cod_usu = filter_input(INPUT_POST, 'cod_usu', FILTER_VALIDATE_INT);
            $fecha_tur = filter_input(INPUT_POST, 'fecha_tur', FILTER_SANITIZE_STRING);
            $hora_tur = filter_input(INPUT_POST, 'hora_tur', FILTER_SANITIZE_STRING);
            
            // El médico (cod_med) es opcional.
            $cod_med_input = filter_input(INPUT_POST, 'cod_med', FILTER_VALIDATE_INT);
            $cod_med = ($cod_med_input === false || $cod_med_input === null) ? null : $cod_med_input;

            // 2. Validación crítica
            if (empty($cod_tur) || $cod_ser === false || $cod_usu === false || empty($fecha_tur) || empty($hora_tur)) {
                header("Location: ../view/gestion/turnos.php?error=Datos_de_edicion_invalidos");
                break;
            }

            // 3. Llamar al método del modelo
            if (Turno::editar($cod_tur, $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur)) { 
                header("Location: ../view/gestion/turnos.php?mensaje=turno_editado");
            } else {
                header("Location: ../view/gestion/turnos.php?error=Error_al_editar_el_turno_o_la_fecha_y_hora_ya_estan_reservadas");
            }
            break;

        case 'eliminar':
            // 1. Sanitizar y validar el ID del turno
            $cod_tur = filter_input(INPUT_POST, 'cod_tur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            
            if (empty($cod_tur)) {
                header("Location: ../view/gestion/turnos.php?error=ID_de_turno_invalido_para_eliminar");
                break;
            }

            // 2. Llamar al método del modelo
            if (Turno::eliminar($cod_tur)) {
                header("Location: ../view/gestion/turnos.php?mensaje=turno_eliminado");
            } else {
                header("Location: ../view/gestion/turnos.php?error=Error_al_eliminar_el_turno");
            }
            break;

        default:
            header("Location: ../view/gestion/turnos.php?error=accion_invalida");
            break;
    }
    
    exit(); // Detener la ejecución después de la redirección POST
} 

// -----------------------------------------------------------
// ## Manejo de Solicitudes GET (Obtener turno por ID)
// -----------------------------------------------------------

elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    
    // 1. Sanitizar y validar el ID para la consulta GET
    $cod_tur = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    
    if (empty($cod_tur)) {
        http_response_code(400); // Bad Request
        header('Content-Type: application/json');
        echo json_encode(['error' => 'ID de turno inválido o ausente.']);
        exit();
    }
    
    // 2. Llamar al método del modelo
    $turno = Turno::obtenerPorId($cod_tur);
    
    // 3. Determinar la respuesta HTTP y el contenido
    if ($turno) {
        http_response_code(200); // OK
    } else {
        http_response_code(404); // Not Found
        $turno = ['error' => 'Turno no encontrado.'];
    }

    header('Content-Type: application/json');
    echo json_encode($turno);
    exit(); // Detener la ejecución después de la respuesta GET
} 

// -----------------------------------------------------------
// ## Manejo por Defecto
// -----------------------------------------------------------

else {
    // Redirigir a la vista de gestión si la solicitud no fue manejada
    header("Location: ../view/gestion/turnos.php");
    exit();
}
?>