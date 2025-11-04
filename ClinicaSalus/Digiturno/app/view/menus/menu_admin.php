<?php
session_start();
// Asegúrate de que la sesión 'usuario_nombre' exista para evitar errores
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Administrador - Clínica Vitalis</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* BASE Y ESTRUCTURA */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif; /* Usamos Inter como default, Times para ser más fiel a tu estilo */
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            background-image: url("../img/clinica.webp");
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Asegura que el fondo permanezca fijo */
            color: #003f6b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        header {
            background-color: #005b96;
            color: white;
            padding: 20px 40px;
            position: relative;
            display: flex;
            align-items: center;
            min-height: 140px; /* Suficiente espacio para el logo */
        }

        .logo-img {
            position: absolute;
            top: 10px;
            left: 10px;
            height: 120px;
        }

        header h1 {
            margin: 0;
            font-size: 32px;
            padding-left: 140px; /* Mueve el título para evitar el logo */
        }

        /* NAVEGACIÓN */
        nav {
            background-color: #003f6b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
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

        .nav-right h1 {
            font-size: 18px;
            color: #f4f4f4;
            margin: 0;
            padding: 0 10px;
        }

        /* CONTENEDOR PRINCIPAL */
        .main-content {
            flex-grow: 1; /* Ocupa el espacio restante */
            padding: 20px;
        }

        .contenedor {
            max-width: 1000px;
            margin: 50px auto; /* Centrado horizontal */
            padding: 40px;
            background: rgba(255, 255, 255, 0.95); /* Fondo semitransparente para legibilidad */
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        
        /* CUADRÍCULA DE SERVICIOS */
        .servicios {
            display: grid;
            /* Crea columnas flexibles que miden al menos 300px */
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .servicio {
            /* Estilo de la tarjeta (Card) */
            background-color: #dbf0ff; 
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
        }

        .servicio:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .servicio h3 {
            margin-bottom: 15px;
            color: #003e73;
            font-size: 20px;
        }

        .servicio a {
            text-decoration: none;
            background-color: #007acc;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            display: inline-block;
            transition: background-color 0.2s ease;
            font-weight: 600;
        }

        .servicio a:hover {
            background-color: #005b96;
        }

        /* FOOTER */
        footer {
            background-color: #003f6b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: auto; /* Empuja el footer al final */
        }

        /* MEDIA QUERIES (Responsividad) */
        @media (max-width: 768px) {
            header {
                padding: 10px 20px;
                flex-direction: column;
                min-height: auto;
            }
            .logo-img {
                position: static;
                height: 80px;
                margin-bottom: 10px;
            }
            header h1 {
                padding-left: 0;
                text-align: center;
                font-size: 24px;
            }
            nav {
                flex-direction: column;
            }
            .nav-left, .nav-right {
                flex-direction: column;
                width: 100%;
            }
            .nav-right h1 {
                padding: 10px 0;
            }
            .contenedor {
                margin: 20px 10px;
                padding: 20px;
            }
            .servicios {
                grid-template-columns: 1fr; /* Una sola columna en móvil */
            }
        }
    </style>
</head>
<body>
    <header>
        <img src="../img/vitalis.png" class="logo-img" alt="Logo Clínica Vitalis">
        <h1>Clínica Vitalis - Panel de Administración</h1>
    </header>

    <nav>
        <div class="nav-left">
            <a href="../login.php">Cerrar Sesión</a>
            <a href="#">Inicio</a>
            <a href="../menus/hel.html">Soporte Guía</a>
        </div>
        <div class="nav-right">
            <h1>Bienvenido, <?php echo htmlspecialchars($usuario_nombre); ?></h1>
        </div>
    </nav>
    
    <div class="main-content">
        <div class="contenedor">
            <h2>Gestión del Sistema</h2>
            <p style="margin-bottom: 30px; font-size: 1.1em;">Utiliza las siguientes tarjetas para acceder a las áreas de administración.</p>
            
            <div class="servicios">
                
                <div class="servicio">
                    <h3>Gestión de Usuarios</h3>
                    <p>Crea, edita o elimina cuentas de médicos, pacientes y administradores.</p>
                    <a href="../gestion/usuarios.php">Gestionar Usuarios</a>
                </div>

                <div class="servicio">
                    <h3>Gestión de Turnos</h3>
                    <p>Revisa y modifica los turnos agendados en todo el sistema.</p>
                    <a href="../gestion/turnos.php">Ver y Modificar Turnos</a>
                </div>

                <div class="servicio">
                    <h3>Gestión de Servicios</h3>
                    <p>Administra la lista de especialidades, tratamientos o servicios de la clínica.</p>
                    <a href="../gestion/servicios.php">Gestionar Servicios</a>
                </div>
                
                <div class="servicio">
                    <h3>Gestión de Roles</h3>
                    <p>Define y modifica los permisos y roles de los usuarios del sistema.</p>
                    <a href="../gestion/rol.php">Gestionar Roles</a>
                </div>

                <div class="servicio">
                    <h3>Tipos de Identificación</h3>
                    <p>Administra los tipos de documentos de identidad aceptados (DNI, Pasaporte, etc.).</p>
                    <a href="../gestion/tipos_identificacion.php">Modificar Tipos</a>
                </div>
                
                <div class="servicio">
                    <h3>Reportes y Estadísticas</h3>
                    <p>Genera informes sobre ocupación, pacientes y rendimiento general.</p>
                    <a href="../gestion/reportes.php">Generar Reportes</a>
                </div>
                
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
    </footer>

</body>
</html>