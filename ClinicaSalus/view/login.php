<?php
// login.php (Ruta asumida: vistas/login.php)
// Inicia la sesión o la reanuda para verificar si ya está logueado
session_start();
if (isset($_SESSION['cod_usu'])) {
    // Redirigir si el usuario ya está logueado según su rol
    switch ($_SESSION['usuario_rol']) {
        case 1: // Administrador
            header("Location: menus/menu_admin.php");
            break;
        case 2: // Paciente
            header("Location: menu_paciente.php");
            break;
        case 3: // Médico
            header("Location: menus/medico_menu.php");
            break;
        case 4: // Auxiliar
            header("Location: menus/menu_admin.php");
            break;
        case 5: // Recepcionista
            header("Location: menus/menu_admin.php");
            break;
        default:
            header("Location: index.php");
            break;
    }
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
    <link rel="shortcut icon" type="image/x-icon" href="img/vitalisblan.png">
    <style>
        :root {
            --color-primary: #005b96;
            --color-secondary: #003f6b;
            --color-accent: #007acc;
            --color-success: #28a745;
            --color-danger: #dc3545;
            --color-warning: #ffc107;
            --color-info: #17a2b8;
            --color-white: #ffffff;
            --color-gray-100: #f8f9fa;
            --color-gray-200: #e9ecef;
            --color-gray-300: #dee2e6;
            --color-gray-500: #6c757d;
            --color-text: #2c3e50;
            --color-text-light: #6c757d;
            --gradient-primary: linear-gradient(135deg, #005b96 0%, #003f6b 100%);
            --gradient-glass: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.05) 100%);
            --gradient-glass-dark: linear-gradient(135deg, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0.05) 100%);
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
            --shadow-md: 0 4px 15px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.15);
            --shadow-xl: 0 20px 50px rgba(0,0,0,0.2);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --border-radius: 12px;
            --border-radius-lg: 20px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Background Image Static */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('img/clinica_salus.2.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
            animation: backgroundFadeIn 2s ease-out;
        }

        /* Animated logo overlay */
        body::after {
            content: '';
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 200px;
            background-image: url('img/clinica_salus.png');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.15;
            z-index: -1;
            animation: logoFloat 6s ease-in-out infinite;
            filter: blur(1px);
        }

        /* Overlay for better readability */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(0, 91, 150, 0.4) 0%, rgba(0, 63, 107, 0.6) 100%);
            backdrop-filter: blur(2px);
            z-index: -1;
            animation: overlayFadeIn 3s ease-out;
        }

        /* Login Container - Glassmorphism Design */
        .login-container {
            width: 90%;
            max-width: 450px;
            padding: 3rem 2.5rem;
            position: relative;
            z-index: 10;

            background: var(--gradient-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.18);

            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-xl);
            animation: containerFadeInUp 1.2s cubic-bezier(0.4, 0, 0.2, 1);

            /* Subtle inner shadow for depth */
            box-shadow:
                0 8px 32px rgba(31, 38, 135, 0.37),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
        }

        /* Logo at the top center of login container */
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-container img {
            height: 80px;
            width: auto;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
            transition: var(--transition);
            animation: logoPulse 3s ease-in-out infinite;
        }

        .logo-container img:hover {
            transform: scale(1.05);
        }

        .logo-container h3 {
            color: var(--color-white);
            margin: 1rem 0 0.5rem 0;
            font-size: 1.5rem;
            font-weight: 300;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .logo-container p {
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* Navigation Links */
        .nav-links {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            display: flex;
            gap: 1rem;
            z-index: 20;
        }

        .nav-link {
            width: 40px;
            height: 40px;
            background: var(--gradient-glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            text-decoration: none;
            font-size: 1.2rem;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
        }

        .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: rgba(255, 255, 255, 0.2);
        }

        /* Form Header */
        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h2 {
            color: var(--color-white);
            margin: 0;
            font-size: 2rem;
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            background: linear-gradient(135deg, #ffffff 0%, rgba(255, 255, 255, 0.8) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
            font-size: 0.95rem;
            font-weight: 400;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            color: var(--color-white);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid transparent;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 500;
            color: var(--color-text);
            transition: var(--transition);
            backdrop-filter: blur(10px);

            /* Remove default styling */
            box-shadow:
                0 4px 15px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .input-wrapper input::placeholder {
            color: rgba(108, 117, 125, 0.8);
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--color-primary);
            background: var(--color-white);
            box-shadow:
                0 0 0 4px rgba(0, 91, 150, 0.2),
                0 8px 25px rgba(0, 91, 150, 0.15);
            transform: translateY(-1px);
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-primary);
            font-size: 1.2rem;
            z-index: 2;
        }

        /* Button Styling */
        .btn-submit {
            width: 100%;
            background: var(--gradient-primary);
            color: var(--color-white);
            border: none;
            padding: 1.25rem 2rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 1rem;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 91, 150, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 91, 150, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
            transition: transform 0.1s ease;
        }

        /* Links Section */
        .links-section {
            margin-top: 2rem;
            text-align: center;
        }

        .links-section a {
            color: var(--color-white);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .links-section a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }

        /* Notification Messages */
        .message {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: messageSlideIn 0.5s ease-out;
        }

        .message-success {
            background: rgba(40, 167, 69, 0.8);
            color: var(--color-white);
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .message-error {
            background: rgba(220, 53, 69, 0.8);
            color: var(--color-white);
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .login-container {
                margin: 1rem;
                padding: 2rem 1.5rem;
                max-width: none;
                width: calc(100% - 2rem);
            }

            .logo-container img {
                height: 60px;
            }

            .logo-container h3 {
                font-size: 1.2rem;
            }

            .form-header h2 {
                font-size: 1.6rem;
            }

            .input-wrapper input {
                padding: 0.9rem 0.9rem 0.9rem 2.8rem;
                font-size: 0.95rem;
            }

            .btn-submit {
                padding: 1rem 1.5rem;
                font-size: 1rem;
            }

            .nav-links {
                gap: 0.5rem;
            }

            .nav-link {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }
        }

        /* Animations */
        @keyframes backgroundFadeIn {
            from {
                opacity: 0;
                transform: scale(1.1);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes overlayFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes containerFadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translate(-50%, -50%) rotate(0deg) scale(1);
                opacity: 0.15;
            }
            50% {
                transform: translate(-50%, -50%) rotate(2deg) scale(1.05);
                opacity: 0.1;
            }
        }

        @keyframes logoPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.02);
                opacity: 0.9;
            }
        }

        @keyframes messageSlideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Loading Animation */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.4),
                transparent
            );
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { left: -100%; }
            100% { left: 100%; }
        }
    </style>
</head>
<body>
    <!-- Background overlay for better text readability -->
    <div class="overlay"></div>

    <!-- Navigation links with glass effect -->
    <div class="nav-links">
        <a href="index.php" class="nav-link" title="Volver al Inicio">
            <i class="fas fa-home"></i>
        </a>
    </div>

    <!-- Main login container with glassmorphism effect -->
    <div class="login-container">
        <!-- Logo and brand section -->
        <div class="logo-container">
            <img src="img/clinica_salus.png" alt="Clínica Salus Logo">
            <h3>Clínica Salus</h3>
            <p>Sistema de Gestión Médica</p>
        </div>

        <!-- Form header -->
        <div class="form-header">
            <h2>Acceso al Sistema</h2>
            <p>Ingrese sus credenciales para continuar</p>
        </div>

        <!-- Notification messages -->
        <?php if (isset($_GET['error'])): ?>
            <div class="message message-error">
                <i class="fas fa-exclamation-triangle"></i>
                <span>
                <?php
                switch ($_GET['error']) {
                    case 'credenciales_invalidas':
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
                </span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
            <div class="message message-success">
                <i class="fas fa-check-circle"></i>
                <span>Sesión cerrada exitosamente.</span>
            </div>
        <?php endif; ?>

        <!-- Login form -->
        <form method="POST" action="../controller/login.controller.php">
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" placeholder="usuario@clinicasalus.com" required autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>

            <button class="btn-submit" type="submit">
                <i class="fas fa-sign-in-alt"></i>
                Iniciar Sesión
            </button>
        </form>

        <!-- Registration link -->
        <div class="links-section">
            <a href="registro.php">
                <i class="fas fa-user-plus"></i>
                ¿No tienes cuenta? Regístrate aquí
            </a>
        </div>
    </div>

    <!-- Enhanced JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate form elements with delay
            const inputs = document.querySelectorAll('.input-wrapper input');
            inputs.forEach((input, index) => {
                input.style.opacity = '0';
                input.style.transform = 'translateX(-20px)';
                setTimeout(() => {
                    input.style.transition = 'all 0.5s ease-out';
                    input.style.opacity = '1';
                    input.style.transform = 'translateX(0)';
                }, 300 + (index * 100));
            });

            // Add floating animation to background logo on mouse move
            document.addEventListener('mousemove', function(e) {
                const logoOverlay = document.body.querySelector('body::after');
                if (logoOverlay) {
                    const mouseX = e.clientX / window.innerWidth - 0.5;
                    const mouseY = e.clientY / window.innerHeight - 0.5;
                    logoOverlay.style.transform = `translate(-50%, -50%) translate(${mouseX * 10}px, ${mouseY * 10}px)`;
                }
            });

            // Button ripple effect
            const button = document.querySelector('.btn-submit');
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.6);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    left: ${e.offsetX}px;
                    top: ${e.offsetY}px;
                    width: 20px;
                    height: 20px;
                `;

                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });

            // Focus enhancements
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach(group => {
                const input = group.querySelector('input');
                const label = group.querySelector('label');

                input.addEventListener('focus', function() {
                    group.style.transform = 'scale(1.02)';
                });

                input.addEventListener('blur', function() {
                    group.style.transform = 'scale(1)';
                });
            });

            // Auto-hide messages after 5 seconds
            const messages = document.querySelectorAll('.message');
            messages.forEach(message => {
                setTimeout(() => {
                    message.style.animation = 'messageSlideIn 0.5s ease-out reverse';
                    setTimeout(() => message.remove(), 500);
                }, 5000);
            });
        });
    </script>

    <!-- Font Awesome for enhanced icons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
