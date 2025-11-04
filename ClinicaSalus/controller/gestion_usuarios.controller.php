<?php
require_once "../model/gestion.usuarios.php";

// Encabezados para evitar la caché
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// -----------------------------------------------------------
// ## Manejo de Solicitudes POST (CRUD)
// -----------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Si la acción no está definida, redirigir.
    if (!isset($_POST['accion'])) {
        header("Location: ../view/gestion/usuarios.php?error=no_se_especifico_accion");
        exit();
    }
    
    // Limpieza y manejo de la acción
    $accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    switch ($accion) {
        
        case 'agregar':
            // 1. Sanitizar y validar las entradas
            $nombre = filter_input(INPUT_POST, 'nom_usu', FILTER_SANITIZE_STRING);
            $apellido = filter_input(INPUT_POST, 'ape_usu', FILTER_SANITIZE_STRING); 
            $numId = filter_input(INPUT_POST, 'numId_usu', FILTER_SANITIZE_STRING);
            $correo = filter_input(INPUT_POST, 'cor_usu', FILTER_VALIDATE_EMAIL); // Uso de FILTER_VALIDATE_EMAIL
            $contrasena = $_POST['con_usu'] ?? null; // Lo tomamos sin filtrar para el hashing

            // Campos opcionales o códigos (validar como INT)
            $telefono = filter_input(INPUT_POST, 'tel_usu', FILTER_SANITIZE_STRING) ?? null;
            $direccion = filter_input(INPUT_POST, 'dir_usu', FILTER_SANITIZE_STRING) ?? null;
            $fechaNacimiento = filter_input(INPUT_POST, 'fechaNa_usu', FILTER_SANITIZE_STRING) ?? null;
            $rolCodigo = filter_input(INPUT_POST, 'cod_rol', FILTER_VALIDATE_INT);
            $tipoId = filter_input(INPUT_POST, 'cod_tiid', FILTER_VALIDATE_INT); 
            $estadoCodigo = filter_input(INPUT_POST, 'cod_est', FILTER_VALIDATE_INT); 

            // 2. Validación crítica
            if (empty($nombre) || empty($apellido) || empty($numId) || !$correo || !$rolCodigo || !$tipoId || !$estadoCodigo || empty($contrasena)) {
                header("Location: ../view/gestion/usuarios.php?error=Faltan_datos_obligatorios_o_el_correo_es_invalido");
                break;
            }

            // 3. Hashing de la contraseña (CRÍTICO DE SEGURIDAD)
            $hashedPassword = password_hash($contrasena, PASSWORD_DEFAULT);

            // 4. Verificar existencia y agregar
            if (Usuario::verificarExistencia($numId, $correo)) {
                header("Location: ../view/gestion/usuarios.php?error=usuario_existente");
            } else {
                if (Usuario::agregar($nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $hashedPassword, $tipoId, $estadoCodigo)) {
                    header("Location: ../view/gestion/usuarios.php?mensaje=usuario_agregado");
                } else {
                    header("Location: ../view/gestion/usuarios.php?error=agregar_usuario");
                }
            }
            break;

        case 'editar':
            // 1. Sanitizar y validar las entradas
            $id = filter_input(INPUT_POST, 'cod_usu', FILTER_VALIDATE_INT);
            $nombre = filter_input(INPUT_POST, 'nom_usu', FILTER_SANITIZE_STRING);
            $apellido = filter_input(INPUT_POST, 'ape_usu', FILTER_SANITIZE_STRING);
            $numId = filter_input(INPUT_POST, 'numId_usu', FILTER_SANITIZE_STRING);
            $correo = filter_input(INPUT_POST, 'cor_usu', FILTER_VALIDATE_EMAIL);
            $contrasena = $_POST['con_usu'] ?? null;

            // Campos opcionales o códigos
            $telefono = filter_input(INPUT_POST, 'tel_usu', FILTER_SANITIZE_STRING) ?? null;
            $direccion = filter_input(INPUT_POST, 'dir_usu', FILTER_SANITIZE_STRING) ?? null;
            $fechaNacimiento = filter_input(INPUT_POST, 'fechaNa_usu', FILTER_SANITIZE_STRING) ?? null;
            $rolCodigo = filter_input(INPUT_POST, 'cod_rol', FILTER_VALIDATE_INT);
            $tipoId = filter_input(INPUT_POST, 'cod_tiid', FILTER_VALIDATE_INT);
            $estadoCodigo = filter_input(INPUT_POST, 'cod_est', FILTER_VALIDATE_INT);

            // 2. Validación crítica
            if (!$id || empty($nombre) || empty($apellido) || empty($numId) || !$correo || !$rolCodigo || !$tipoId || !$estadoCodigo) {
                header("Location: ../view/gestion/usuarios.php?error=Datos_de_edicion_invalidos&editar=" . $id);
                break;
            }

            // 3. Obtener la contraseña actual del usuario para mantenerla si no se proporciona una nueva
            $usuario_actual = Usuario::obtenerPorId($id);
            $hashedPassword = $usuario_actual ? $usuario_actual['con_usu'] : null;

            // 4. Manejo de Contraseña: HASHING solo si se proporciona una nueva
            if (!empty($contrasena) && strlen($contrasena) >= 8) {
                $hashedPassword = password_hash($contrasena, PASSWORD_DEFAULT);
            }

            // 5. Llamar al método del modelo
            if (Usuario::editar($id, $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $hashedPassword, $tipoId, $estadoCodigo)) {
                header("Location: ../view/gestion/usuarios.php?mensaje=usuario_editado");
            } else {
                header("Location: ../view/gestion/usuarios.php?error=editar_usuario&editar=" . $id);
            }
            break;

        case 'eliminar':
            // 1. Sanitizar y validar el ID
            $id = filter_input(INPUT_POST, 'cod_usu', FILTER_VALIDATE_INT);
            
            if (!$id) {
                header("Location: ../view/gestion/usuarios.php?error=ID_de_usuario_invalido_para_eliminar");
                break;
            }

            // 2. Llamar al método del modelo
            if (Usuario::eliminar($id)) {
                header("Location: ../view/gestion/usuarios.php?mensaje=usuario_eliminado");
            } else {
                header("Location: ../view/gestion/usuarios.php?error=eliminar_usuario_en_uso");
            }
            break;

        default:
            header("Location: ../view/gestion/usuarios.php?error=accion_invalida");
            break;
    }
    
    exit();
} 

// -----------------------------------------------------------
// ## Manejo de Solicitudes GET (Obtener usuario por ID)
// -----------------------------------------------------------

elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    
    // 1. Sanitizar y validar el ID
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if (!$id) {
        http_response_code(400); // Bad Request
        header('Content-Type: application/json');
        echo json_encode(['error' => 'ID de usuario inválido o ausente.']);
        exit();
    }
    
    // 2. Llamar al método del modelo
    $usuario = Usuario::obtenerPorId($id);
    
    // 3. Determinar la respuesta HTTP y el contenido
    if ($usuario) {
        // CRÍTICO: Eliminar la contraseña del objeto antes de enviarlo por JSON
        unset($usuario['con_usu']);
        
        http_response_code(200); // OK
    } else {
        http_response_code(404); // Not Found
        $usuario = ['error' => 'Usuario no encontrado.'];
    }

    header('Content-Type: application/json');
    echo json_encode($usuario);
    exit();
} 

// -----------------------------------------------------------
// ## Manejo por Defecto
// -----------------------------------------------------------

else {
    header("Location: ../view/gestion/usuarios.php");
    exit();
}
?>
