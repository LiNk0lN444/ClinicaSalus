<?php
// Incluir el modelo de servicios.
require_once "../model/gestion.servicios.php";

// Encabezados para evitar la caché, lo cual es útil en controladores de redirección.
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

## Manejo de Solicitudes POST (CRUD)
// -----------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Si la acción no está definida, redirigir.
    if (!isset($_POST['accion'])) {
        header("Location: ../view/gestion/servicios.php?error=no_se_especifico_accion");
        exit();
    }
    
    // Limpieza y manejo de la acción
    $accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    switch ($accion) {
        
        case 'agregar':
            // 1. Sanitizar las entradas
            $nom_ser = filter_input(INPUT_POST, 'nom_ser', FILTER_SANITIZE_STRING);
            $des_ser = filter_input(INPUT_POST, 'des_ser', FILTER_SANITIZE_STRING); 
            $mod_ser = filter_input(INPUT_POST, 'mod_ser', FILTER_SANITIZE_STRING); 

            // Polish: Convert empty strings to null for optional database fields
            $des_ser = empty($des_ser) ? null : $des_ser;
            $mod_ser = empty($mod_ser) ? null : $mod_ser;

            // 2. Validación básica de campos obligatorios
            if (empty($nom_ser)) {
                 header("Location: ../view/gestion/servicios.php?error=El_nombre_del_servicio_es_obligatorio");
                 break;
            }

            // 3. Llamar al método del modelo
            if (Servicio::agregar($nom_ser, $des_ser, $mod_ser)) {
                header("Location: ../view/gestion/servicios.php?mensaje=servicio_agregado");
            } else {
                // Asumiendo que el modelo retorna false si hay error o el nombre ya existe (UNIQUE constraint)
                header("Location: ../view/gestion/servicios.php?error=Error_al_agregar_el_servicio_o_ya_existe"); 
            }
            break;

        case 'editar':
            // 1. Sanitizar y validar las entradas
            $cod_ser = filter_input(INPUT_POST, 'cod_ser', FILTER_VALIDATE_INT);
            $nom_ser = filter_input(INPUT_POST, 'nom_ser', FILTER_SANITIZE_STRING);
            $des_ser = filter_input(INPUT_POST, 'des_ser', FILTER_SANITIZE_STRING);
            $mod_ser = filter_input(INPUT_POST, 'mod_ser', FILTER_SANITIZE_STRING);

            // Polish: Convert empty strings to null for optional database fields
            $des_ser = empty($des_ser) ? null : $des_ser;
            $mod_ser = empty($mod_ser) ? null : $mod_ser;

            // 2. Validación crítica de ID y nombre
            if ($cod_ser === false || $cod_ser === null || empty($nom_ser)) {
                header("Location: ../view/gestion/servicios.php?error=Datos_de_edicion_invalidos");
                break;
            }

            // 3. Llamar al método del modelo
            if (Servicio::editar($cod_ser, $nom_ser, $des_ser, $mod_ser)) {
                header("Location: ../view/gestion/servicios.php?mensaje=servicio_editado");
            } else {
                header("Location: ../view/gestion/servicios.php?error=Error_al_editar_el_servicio_o_el_nombre_ya_existe");
            }
            break;

        case 'eliminar':
            // 1. Sanitizar y validar el ID
            $cod_ser = filter_input(INPUT_POST, 'cod_ser', FILTER_VALIDATE_INT);
            
            if ($cod_ser === false || $cod_ser === null) {
                header("Location: ../view/gestion/servicios.php?error=ID_de_servicio_invalido_para_eliminar");
                break;
            }

            // 2. Llamar al método del modelo
            if (Servicio::eliminar($cod_ser)) {
                header("Location: ../view/gestion/servicios.php?mensaje=servicio_eliminado");
            } else {
                header("Location: ../view/gestion/servicios.php?error=Error_al_eliminar_el_servicio_o_esta_en_uso");
            }
            break;

        default:
            header("Location: ../view/gestion/servicios.php?error=accion_invalida");
            break;
    }
    
    exit(); // Detener la ejecución después de la redirección POST
} 

## Manejo de Solicitudes GET (Obtener servicio por ID)
---

elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    
    // 1. Sanitizar y validar el ID para la consulta GET
    $cod_ser = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if ($cod_ser === false || $cod_ser === null) {
        http_response_code(400); // Bad Request
        header('Content-Type: application/json');
        echo json_encode(['error' => 'ID de servicio inválido o ausente.']);
        exit();
    }
    
    // 2. Llamar al método del modelo
    $servicio = Servicio::obtenerPorId($cod_ser);
    
    // 3. Determinar la respuesta HTTP y el contenido
    if ($servicio) {
        http_response_code(200); // OK
    } else {
        http_response_code(404); // Not Found
        $servicio = ['error' => 'Servicio no encontrado.'];
    }

    header('Content-Type: application/json');
    echo json_encode($servicio);
    exit(); // Detener la ejecución después de la respuesta GET
} 

## Manejo por Defecto
---

else {
    // Redirigir a la vista de gestión si la solicitud no fue manejada
    header("Location: ../view/gestion/servicios.php");
    exit();
}
?>