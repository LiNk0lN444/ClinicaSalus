<?php
// registro.php (Ruta asumida: vistas/registro.php)
session_start();

// Redirigir si el usuario ya está logueado según su rol
if (isset($_SESSION['cod_usu'])) {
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

// Lógica para inicializar el array de tipos de identificación
$tipos_identificacion = [
    'CC' => 'Cédula de Ciudadanía',
    'TI' => 'Tarjeta de Identidad',
    'CE' => 'Cédula de Extranjería',
    'PA' => 'Pasaporte'
];

// Función para obtener el mensaje de error (si existe)
function get_error_message($error_code) {
    switch ($error_code) {
        case 'campos_vacios':
            return "Por favor, complete todos los campos obligatorios.";
        case 'password_mismatch':
            return "Las contraseñas no coinciden.";
        case 'email_existente':
            return "El correo electrónico ya está registrado.";
        case 'identificacion_existente':
            return "El número de identificación ya está registrado.";
        case 'error_registro':
            return "Error al intentar registrar el usuario. Intente de nuevo.";
        case 'conexion_db': // Añadido para mejor diagnóstico
            return "Error de conexión con la base de datos. Contacte a soporte.";
        default:
            return "Ocurrió un error desconocido. Intente de nuevo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Paciente - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS Variables for Consistent Design */
        :root {
            --color-primary: #005b96;      /* Azul principal */
            --color-secondary: #003f6b;    /* Azul oscuro */
            --color-success-border: #80cf64; /* Borde de foco/éxito */
            --color-light-bg: #e0f2ff;     /* Color de fondo suave */
            --color-link: #2f14f8;         /* Azul para enlaces */
            --color-error: #d9534f;        /* Rojo para errores */
            --color-success: #28a745;      /* Verde para éxito */
        }

        @keyframes backgroundAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes inputGlow {
            0% { box-shadow: 0 0 5px rgba(0, 91, 150, 0.5); }
            50% { box-shadow: 0 0 15px rgba(0, 91, 150, 0.8), 0 0 30px rgba(0, 91, 150, 0.4); }
            100% { box-shadow: 0 0 5px rgba(0, 91, 150, 0.5); }
        }

        /* Animated Background */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(-45deg, #e0f2ff, #b3d9ff, #87ceeb, #add8e6);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--color-secondary);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('img/clinica_salus.png');
            background-size: cover;
            background-position: center;
            background-blend-mode: multiply;
            opacity: 0.3;
            z-index: -1;
            animation: backgroundAnimation 20s ease infinite;
        }

        body::after {
            background-image: url('img/clinica_salus.2.jpg');
            animation: backgroundAnimation 20s ease infinite reverse;
            opacity: 0.2;
        }

        /* Registration Container */
        .registro-container {
            width: 90%;
            max-width: 500px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            position: relative;
            animation: fadeInUp 1.5s ease-out;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
        }

        /* Back Link */
        .back-link {
            position: absolute;
            top: 15px;
            left: 15px;
            font-size: 28px;
            text-decoration: none;
            color: var(--color-secondary);
            transition: all 0.3s ease;
            animation: slideIn 1s ease-out;
        }
        .back-link:hover {
            color: var(--color-primary);
            transform: scale(1.1) translateX(-5px);
        }

        /* Heading */
        h2 {
            text-align: center;
            background: linear-gradient(45deg, #007bff, #0056b3);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 25px;
            font-size: 2.2em;
            font-weight: 700;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
            animation: scaleIn 1s ease-out 0.5s both;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            animation: fadeInUp 1s ease-out;
        }

        .form-group:nth-child(1) { animation-delay: 0.6s; }
        .form-group:nth-child(2) { animation-delay: 0.7s; }
        .form-group:nth-child(3) { animation-delay: 0.8s; }
        .form-group:nth-child(4) { animation-delay: 0.9s; }
        .form-group:nth-child(5) { animation-delay: 1.0s; }
        .form-group:nth-child(6) { animation-delay: 1.1s; }

        .form-group.full-width {
            grid-column: span 2;
            animation-delay: 0.6s;
        }

        .form-group label {
            margin-bottom: 8px;
            font-size: 1.1em;
            font-weight: 600;
            color: var(--color-secondary);
            transition: color 0.3s ease;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper input,
        .input-wrapper select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--color-success-border);
            border-radius: 25px;
            background: rgba(255,255,255,0.9);
            box-sizing: border-box;
            font-size: 1em;
            transition: all 0.4s ease;
            position: relative;
            z-index: 1;
        }

        .input-wrapper input:focus,
        .input-wrapper select:focus {
            outline: none;
            border-color: var(--color-primary);
            animation: inputGlow 2s ease-in-out infinite;
            transform: translateY(-2px);
        }

        .input-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.8), transparent);
            border-radius: 25px;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        .input-wrapper:focus-within::before {
            opacity: 1;
            animation: slideIn 0.5s ease;
        }

        /* Button Styling */
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--color-primary), #007bff);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.2em;
            font-weight: 700;
            margin-top: 10px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: scaleIn 1s ease-out 1.3s both;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s ease;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,91,150,0.4);
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        /* Login Link */
        .login-link {
            margin-top: 30px;
            text-align: center;
            font-size: 1em;
            animation: fadeInUp 1s ease-out 1.5s both;
        }

        .login-link a {
            color: var(--color-link);
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-link a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-link);
            transition: width 0.3s ease;
        }

        .login-link a:hover {
            color: var(--color-primary);
        }

        .login-link a:hover::after {
            width: 100%;
        }

        /* Error Message Styling */
        .error-message {
            color: white;
            background: linear-gradient(135deg, var(--color-error), #c9302c);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 12px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 10px;
            font-weight: 600;
            animation: slideIn 1s ease-out;
            box-shadow: 0 5px 15px rgba(217,83,79,0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .registro-container {
                width: 95%;
                padding: 30px 20px;
                animation-delay: 0.2s;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>

    <a href="login.php" class="back-link" title="Volver a Iniciar Sesión">⬅</a>

    <div class="registro-container">
        <h2>Registro de Nuevo Paciente</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <?php echo get_error_message(htmlspecialchars($_GET['error'])); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="../controller/registro.controller.php">

            <div class="form-grid">

                <div class="form-group full-width">
                    <label for="nombre_completo">Nombre Completo</label>
                    <div class="input-wrapper">
                        <input type="text" id="nombre_completo" name="nombre_completo" required autocomplete="name"
                                 value="<?php echo htmlspecialchars($_GET['nombre_completo'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="tipo_identificacion">Tipo de Identificación</label>
                    <div class="input-wrapper">
                        <select id="tipo_identificacion" name="tipo_identificacion" required>
                            <option value="">Seleccione</option>
                            <?php
                            $selected_tipo = htmlspecialchars($_GET['tipo_identificacion'] ?? '');
                            foreach ($tipos_identificacion as $value => $label): ?>
                                <option value="<?php echo $value; ?>"
                                    <?php echo ($selected_tipo === $value) ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="identificacion">Número de Identificación</label>
                    <div class="input-wrapper">
                        <input type="text" id="identificacion" name="identificacion" required
                                 pattern="[0-9]+" title="Solo se permiten números"
                                 value="<?php echo htmlspecialchars($_GET['identificacion'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" required autocomplete="email"
                                 value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="new-password">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirmar Contraseña</label>
                    <div class="input-wrapper">
                        <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password">
                    </div>
                </div>

            </div>

            <button class="btn-submit" type="submit">Registrarse</button>
        </form>

        <div class="login-link">
            ¿Ya tienes una cuenta? <a href="login.php">Iniciar Sesión</a>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
