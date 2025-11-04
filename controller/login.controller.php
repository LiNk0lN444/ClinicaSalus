<?php
session_start();
require_once "../model/usuario.php"; // Modelo Usuario con método login

// Encabezados para evitar la caché en peticiones POST de autenticación.
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // 1. SEGURIDAD: Sanitización y Validación de Entradas
    // Usar filter_input para limpiar y validar el correo.
    $correo = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $contraseña = $_POST['password'] ?? ''; // Tomar la contraseña sin filtrar para el hashing

    if (!$correo) {
        // Redirigir si el formato del correo es inválido
        header("Location: ../view/login.php?error=formato_correo_invalido");
        exit();
    }

    // 2. Intentar login (verifica contraseña internamente)
    $usuario = Usuario::login($correo, $contraseña);

    if ($usuario) {
        // Verificar que la cuenta esté activa
        if ((int)$usuario['cod_est'] === 1) {
            // 3. Configurar Variables de Sesión
            $_SESSION['cod_usu'] = $usuario['cod_usu'];
            $_SESSION['usuario_nombre'] = $usuario['nom_usu'] . ' ' . $usuario['ape_usu'];
            $_SESSION['usuario_rol'] = (int)$usuario['cod_rol'];
            $_SESSION['loggedin'] = true;

            // 4. Redirigir según el rol del usuario
            switch ($_SESSION['usuario_rol']) {
            case 1: // Administrador
                header("Location: ../view/menus/menu_admin.php");
                break;
            case 2: // Paciente/Cliente
                header("Location: ../view/menu_paciente.php");
                break;
            case 3: // Médico
                header("Location: ../view/menus/medico_menu.php");
                break;
                case 4: // Auxiliar
                    header("Location: ../view/menus/menu_admin.php");
                    break;
                case 5: // Recepcionista
                    header("Location: ../view/menus/menu_admin.php");
                    break;
                default:
                    // Rol desconocido: Limpiar sesión y enviar a login
                    session_unset();
                    session_destroy();
                    header("Location: ../view/login.php?error=rol_desconocido");
                    break;
            }
            exit();

        } else {
            // Cuenta inactiva
            header("Location: ../view/login.php?error=cuenta_inactiva");
            exit();
        }

    } else {
        // Credenciales incorrectas
        header("Location: ../view/login.php?error=credenciales_invalidas");
        exit();
    }
} else {
    // Si la solicitud no es POST, redirigir al formulario de login
    header("Location: ../view/login.php");
    exit();
}


?>
