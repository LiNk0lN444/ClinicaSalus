<?php
// menu_paciente.php
session_start();

// 1. Verificar si el usuario está logueado
if (!isset($_SESSION['cod_usu'])) {
    // Si no está logueado, redirigir al login
    header("Location: login.php?error=no_logueado");
    exit();
}

// 2. Obtener el nombre del usuario de manera segura
$usuario_nombre = htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Paciente');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menú Principal - Clínica Vitalis</title>
    <link rel="shortcut icon" type="image/x-icon" href="img/vitalisblan.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        /* Base and Structure */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            color: #003f6b;
            background-color: #f4f4f4;
            background-image: url("img/clinica.webp"); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column; /* For Sticky Footer */
        }

        /* Header Layout (Flexbox for robustness) */
        header {
            background-color: #005b96;
            color: white;
            padding: 20px 40px;
            min-height: 140px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-img {
            height: 120px;
            /* Using margin instead of absolute positioning for better flow */
            margin-right: 20px; 
        }

        .header-text {
            flex-grow: 1;
            text-align: center;
        }
        
        header h1 {
            font-size: 2.5rem;
            margin: 0;
        }
        
        header p {
            margin: 0;
            opacity: 0.9;
        }

        /* Navigation */
        nav {
            background-color: #003f6b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #004f84;
        }

        .nav-left, .nav-right {
            display: flex;
            align-items: center;
        }

        .nav-right h1 {
            color: white; /* Changed from #f4f4f4 to white for consistency */
            font-size: 1.1rem;
            margin: 0;
            padding: 0 10px;
            font-weight: normal;
        }

        /* Hero Section */
        .hero {
            padding: 60px 20px;
            text-align: center;
            color: #005b96;
            text-shadow: 1px 1px 3px rgba(255, 255, 255, 0.7);
        }
        
        .hero h1 {
            font-size: 3rem;
        }
        
        .hero h2 {
            font-size: 1.5rem;
            font-weight: normal;
        }

        /* Main Content Container */
        .main-content {
            flex-grow: 1; /* Allows content area to fill vertical space */
            padding: 20px 0;
        }
        
        .contenedor {
            padding: 40px 20px;
            max-width: 1000px;
            margin: auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .contenedor h2 {
            color: #003f6b;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2rem;
        }

        /* Services Grid */
        .servicios {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .servicio {
            background-color: #e6f0fa; /* Light blue background */
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .servicio:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        .servicio h3 {
            color: #005b96;
            margin-bottom: 10px;
            font-size: 1.4rem;
        }

        .servicio p {
            font-size: 1rem;
            color: #444;
        }

        /* Footer */
        footer {
            background-color: #003f6b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: auto; /* Pushes the footer to the bottom */
        }
        
        /* Media Queries for Responsiveness */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                text-align: center;
                min-height: auto;
            }
            .logo-img {
                height: 80px;
                margin: 0 auto 10px; /* Center the logo */
            }
            .header-text {
                text-align: center;
            }
            nav {
                flex-direction: column;
                align-items: stretch;
            }
            .nav-left, .nav-right {
                flex-direction: column;
                width: 100%;
            }
            nav a {
                padding: 10px 15px;
            }
            .nav-right h1 {
                padding: 10px;
            }
            .hero h1 {
                font-size: 2rem;
            }
            .contenedor {
                margin: 20px 10px;
                padding: 30px 15px;
            }
        }
    </style>
</head>
<body>

    <header>
        <img src="img/vitalis.png" class="logo-img" alt="Logo Vitalis">
        <div class="header-text">
            <h1>Clínica Vitalis</h1>
            <p>Cuidando tu salud con respeto y compromiso</p>
        </div>
    </header>

    <nav>
        <div class="nav-left">
            <a href="../controller/cerrar_sesion.php">Cerrar Sesión</a>
            <a href="menus/nosotros.html">Nosotros</a>
            <a href="menus/paciente_servicios.php">Servicios</a>
            <a href="menus/paciente_turnos.php">Mis Turnos</a>
            <a href="menus/contato.html">Contacto</a>
            <a href="menus/help.php">Soporte Guía</a>
        </div>
        <div class="nav-right">
            <h1>Bienvenido, <?php echo $usuario_nombre; ?></h1>
        </div>
    </nav>

    <div class="main-content">
        <div class="hero">
            <h1>Atención médica rápida y profesional</h1>
            <p><h2>Tu salud es importante para nosotros</h2></p>
        </div>

        <div class="contenedor">
            <h2>Servicios Destacados</h2>
            <div class="servicios">
                <div class="servicio">
                    <h3>Emergencias</h3>
                    <p>La mejor atención para un servicio eficaz y rápido, disponible 24/7.</p>
                </div>
                <div class="servicio">
                    <h3>Consulta Externa</h3>
                    <p>Médicos especializados en todas las áreas para contribuir en tu salud y bienestar.</p>
                </div>
                <div class="servicio">
                    <h3>Laboratorio</h3>
                    <p>Pruebas de salud especializadas y resultados confiables a través de exámenes clínicos.</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
    </footer>

</body>
</html>