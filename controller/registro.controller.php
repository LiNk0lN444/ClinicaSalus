<?php
session_start();

require_once '../model/usuario.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/registro.php");
    exit();
}

// Recolección y saneamiento de datos
$nombre_completo = trim($_POST['nombre_completo'] ?? '');
$tipo_identificacion = trim($_POST['tipo_identificacion'] ?? '');
$identificacion = trim($_POST['identificacion'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

// Array para mantener los datos de rellenado en caso de error
$data_fill = [
    'nombre_completo' => urlencode($nombre_completo),
    'tipo_identificacion' => urlencode($tipo_identificacion),
    'identificacion' => urlencode($identificacion),
    'email' => urlencode($email)
];
$data_query = http_build_query($data_fill);

// Validación Inicial
if (empty($nombre_completo) || empty($tipo_identificacion) || empty($identificacion) || empty($email) || empty($password) || empty($password_confirm)) {
    header("Location: ../view/registro.php?error=campos_vacios&" . $data_query);
    exit();
}

if ($password !== $password_confirm) {
    header("Location: ../view/registro.php?error=password_mismatch&" . $data_query);
    exit();
}

// Verificar si el correo ya existe
$usuario_existente = Usuario::verificarCorreo($email);
if ($usuario_existente) {
    header("Location: ../view/registro.php?error=email_existente&" . $data_query);
    exit();
}

// Separar nombre completo en nombre y apellido
$partes_nombre = explode(' ', $nombre_completo, 2);
$nombre = $partes_nombre[0] ?? '';
$apellido = $partes_nombre[1] ?? '';

// Si no hay apellido, usar el nombre como apellido
if (empty($apellido)) {
    $apellido = $nombre;
}

// Registrar usuario
$registro_exitoso = Usuario::registrar(
    $nombre,
    $apellido,
    $identificacion,
    $tipo_identificacion,
    $email,
    '', // telefono (vacío por ahora)
    '', // direccion (vacía por ahora)
    date('Y-m-d'), // fecha nacimiento (hoy por defecto)
    2, // rol cliente/paciente
    1, // estado activo
    $password
);

if ($registro_exitoso) {
    // Obtener datos del usuario para iniciar sesión
    $usuario = Usuario::login($email, $password);

    if ($usuario) {
        // Configurar variables de sesión
        $_SESSION['cod_usu'] = $usuario['cod_usu'];
        $_SESSION['usuario_nombre'] = $usuario['nom_usu'] . ' ' . $usuario['ape_usu'];
        $_SESSION['usuario_rol'] = $usuario['cod_rol'];
        $_SESSION['loggedin'] = true;

        // Redirigir según el rol
        switch ($usuario['cod_rol']) {
            case 1: // Administrador
                header("Location: ../view/menus/menu_admin.php");
                break;
            case 2: // Cliente/Paciente
                header("Location: ../view/menu_paciente.php");
                break;
            case 3: // Médico
                header("Location: ../view/menus/medico_menu.php");
                break;
            default:
                header("Location: ../view/menu_paciente.php");
                break;
        }
        exit();
    }
}

// Si llega aquí, hubo un error
header("Location: ../view/registro.php?error=error_registro&" . $data_query);
exit();
