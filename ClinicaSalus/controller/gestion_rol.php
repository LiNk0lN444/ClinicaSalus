<?php

require_once "../model/gestion.rol.php";


header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    if (!isset($_POST['accion'])) {
        header("Location: ../view/gestion/rol.php?error=no_se_especifico_accion");
        exit();
    }
    
  
    $accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    switch ($accion) {
        
        case 'agregar':
            
            $nom_rol = filter_input(INPUT_POST, 'nom_rol', FILTER_SANITIZE_STRING);
            $des_rol = filter_input(INPUT_POST, 'des_rol', FILTER_SANITIZE_STRING) ?? null;

            if (empty($nom_rol)) {
                 header("Location: ../view/gestion/rol.php?error=El_nombre_del_rol_es_obligatorio");
                 break;
            }

            if (Rol::agregar($nom_rol, $des_rol)) {
                header("Location: ../view/gestion/rol.php?mensaje=rol_agregado");
            } else {
                header("Location: ../view/gestion/rol.php?error=Error_al_agregar_el_rol_o_ya_existe");
            }
            break;

        case 'editar':
         
            $cod_rol = filter_input(INPUT_POST, 'cod_rol', FILTER_VALIDATE_INT);
            $nom_rol = filter_input(INPUT_POST, 'nom_rol', FILTER_SANITIZE_STRING);
            $des_rol = filter_input(INPUT_POST, 'des_rol', FILTER_SANITIZE_STRING) ?? null;

            if ($cod_rol === false || $cod_rol === null || empty($nom_rol)) {
                header("Location: ../view/gestion/rol.php?error=Datos_de_edicion_invalidos");
                break;
            }

            
            if (Rol::editar($cod_rol, $nom_rol, $des_rol)) {
                header("Location: ../view/gestion/rol.php?mensaje=rol_editado");
            } else {
                header("Location: ../view/gestion/rol.php?error=Error_al_editar_el_rol_o_el_nombre_ya_existe");
            }
            break;

        case 'eliminar':
         
            $cod_rol = filter_input(INPUT_POST, 'cod_rol', FILTER_VALIDATE_INT);
            
            if ($cod_rol === false || $cod_rol === null) {
                header("Location: ../view/gestion/rol.php?error=ID_de_rol_invalido_para_eliminar");
                break;
            }

            if (Rol::eliminar($cod_rol)) {
                header("Location: ../view/gestion/rol.php?mensaje=rol_eliminado");
            } else {
                header("Location: ../view/gestion/rol.php?error=Error_al_eliminar_el_rol_o_esta_en_uso");
            }
            break;

        default:
            header("Location: ../view/gestion/rol.php?error=accion_invalida");
            break;
    }
    
    exit();
} 


elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    
    // Sanitizar y validar el ID para la consulta GET
    $cod_rol = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if ($cod_rol === false || $cod_rol === null) {
        http_response_code(400); // Bad Request
        header('Content-Type: application/json');
        echo json_encode(['error' => 'ID de rol inválido o ausente.']);
        exit();
    }
    
    $rol = Rol::obtenerPorId($cod_rol);
    
    // Determinar la respuesta HTTP y el contenido
    if ($rol) {
        http_response_code(200); // OK
    } else {
        http_response_code(404); // Not Found
        $rol = ['error' => 'Rol no encontrado.'];
    }

    header('Content-Type: application/json');
    echo json_encode($rol);
    exit(); // Finaliza la ejecución después de la respuesta GET
} 


else {
    // Redirigir a la vista de gestión si la acción no fue manejada
    header("Location: ../view/gestion/rol.php");
    exit();
}
?>