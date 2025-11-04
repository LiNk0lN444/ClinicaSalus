<?php
// login.php (Ruta asumida: vistas/login.php)
// Inicia la sesión o la reanuda para verificar si ya está logueado
session_start();
if (isset($_SESSION['cod_usu'])) {
    // Redirigir si el usuario ya está logueado
    header("Location: ../menu_paciente.php");
    exit();
}
// NOTA: El código PHP de la parte superior del archivo se mantiene simple para
// permitir que el manejo de errores 'error' en $_GET se realice en el HTML.
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Clínica Vitalis</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        /* CSS Variables for Clean Design */
        :root {
            --color-primary: #005b96;      /* Azul principal (Clínica Salus) */
            --color-secondary: #003f6b;    /* Azul oscuro (Menú) */
            --color-success-border: #80cf64; /* Borde de foco/éxito */
            --color-light-bg: #abd3fb;     /* Color de fondo suave */
            --color-link: #2f14f8;         /* Azul para enlaces */
        }

        /* Base Styles and Centering */
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
            background-color: var(--color-light-bg);
            
            /* Background Image (Adjust path as needed, using a more standard file name) */
            background-image: url('../img/clinica.webp'); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            
            /* Flexbox to center content */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--color-secondary);
        }

        /* Login Container */
        .login-container {
            width: 90%;
            max-width: 420px; 
            padding: 40px 30px;
            
            /* Semi-transparent white background */
            background-color: rgba(255, 255, 255, 0.95); 
            
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        /* Floating Elements */
        .back-link {
            position: absolute; 
            top: 15px; 
            left: 15px; 
            font-size: 28px; 
            text-decoration: none;
            color: var(--color-secondary);
            transition: color 0.3s;
        }
        .back-link:hover {
            color: var(--color-primary);
        }

        /* Heading */
        h2 {
            text-align: center;
            color: var(--color-primary);
            margin-bottom: 25px;
            font-size: 2em;
        }

        /* Form Styling (Using modern structure for inputs) */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 1.1em;
            font-weight: bold;
            color: var(--color-secondary);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-wrapper input {
            width: 100%;
            padding: 10px 10px 10px 40px; /* Padding for icon */
            border: 2px solid var(--color-success-border);
            border-radius: 20px;
            background-color: white; 
            box-sizing: border-box;
            font-size: 1em;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 5px rgba(0, 91, 150, 0.5); /* Sombra suave en foco */
        }

        .input-wrapper ion-icon {
            position: absolute;
            left: 10px;
            font-size: 1.5em;
            color: var(--color-secondary);
        }

        /* Button Styling */
        .btn-submit {
            width: 100%;
            background-color: var(--color-primary);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 20px; 
            cursor: pointer;
            font-size: 1.1em;
            font-weight: bold;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .btn-submit:hover {
            background-color: #004f84; /* Tono más oscuro de primary */
        }

        /* Registration Link */
        .registrarse {
            margin-top: 25px;
            text-align: center;
            font-size: 1em;
        }
        
        .registrarse a {
            color: var(--color-link);
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        .registrarse a:hover {
            color: var(--color-primary);
            text-decoration: underline;
        }

        /* Error Message Styling */
        .error-message {
            color: white;
            background-color: #d9534f; /* Rojo de error */
            border: 1px solid #ebccd1;
            padding: 10px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        /* Remove the unused logo in the login box */
        .logo-top-right {
             display: none; 
        }

    </style> 
</head>
<body>
    
    <a href="../index.html" class="back-link" title="Volver a la página principal">⬅</a>
    
    <div class="login-container">
        <h2>Acceso de Pacientes</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <?php
                switch ($_GET['error']) {
                    case 'credenciales':
                        echo "Correo o contraseña incorrectos.";
                        break;
                    case 'cuenta_inactiva':
                        echo "Su cuenta ha sido desactivada temporalmente. Contacte al administrador.";
                        break;
                    case 'no_logueado':
                        echo "Debe iniciar sesión para acceder al sistema.";
                        break;
                    default:
                        echo "Ocurrió un error. Intente de nuevo.";
                        break;
                }
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="../controller/login.controller.php">
            
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <div class="input-wrapper">
                    <ion-icon name="mail-outline"></ion-icon>
                    <input type="email" id="email" name="email" required autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-wrapper">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
            </div>

            <button class="btn-submit" type="submit">Iniciar sesión</button>
        </form>

        <div class="registrarse">
            ¿No tienes una cuenta? <a href="../view/registro.php">Regístrate aquí</a>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>