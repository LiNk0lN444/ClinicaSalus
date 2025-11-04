<?php
session_start();
require_once "../model/Autenticacion.php"; // Asegúrate de que esta ruta sea correcta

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

    // 2. Obtener Usuario
    $usuario = Autenticacion::obtenerUsuarioPorCorreo($correo);

    if ($usuario) {
       
        if (password_verify($contraseña, $usuario['con_usu'])) {
            
           
            if ((int)$usuario['cod_est'] === 1) { 
                
                // 5. Configurar Variables de Sesión
                $_SESSION['cod_usu'] = $usuario['cod_usu'];
                $_SESSION['usuario_nombre'] = $usuario['nom_usu'];
                $_SESSION['usuario_rol'] = (int)$usuario['cod_rol']; // Castear a int para el switch
                $_SESSION['loggedin'] = true; 

                // 6. Redirigir según el rol del usuario (Asegúrate de que los códigos de rol y las rutas sean correctas)
                switch ($_SESSION['usuario_rol']) {
                    case 1: // Administrador
                        header("Location: ../view/menus/menu_admin.php");
                        break;
                    case 2: // Paciente/Cliente
                        header("Location: ../view/menu_paciente.php"); 
                        break;
                    case 3: // Médico (Asumiendo que rol 3 es Médico, rol 11 en tu código anterior podría ser un error tipográfico)
                        header("Location: ../view/menus/medico_menu.php"); 
                        break;
                    case 4: // Cocinera/Auxiliar
                        header("Location: ../view/menus/Cocinera.html"); 
                        break;
                    case 5: // Cliente/Otro
                        header("Location: ../view/menus/cliente/Cliente.html"); 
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
            // Contraseña incorrecta
            header("Location: ../view/login.php?error=credenciales_invalidas"); 
            exit();
        }
        
    } else {
        // Usuario no encontrado
        header("Location: ../view/login.php?error=credenciales_invalidas"); 
        exit();
    }
} else {
    // Si la solicitud no es POST, redirigir al formulario de login
    header("Location: ../view/login.php");
    exit();
}
?>