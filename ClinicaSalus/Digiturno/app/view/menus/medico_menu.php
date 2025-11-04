<?php
// app/view/menus/medico_menu.php

session_start();

// Opcional: Redirigir si el usuario no está autenticado o no es un médico
// if (!isset($_SESSION['cod_usu']) || $_SESSION['rol_usu'] !== 'Medico') {
//     header('Location: ../../login.php');
//     exit();
// }

// Podrías obtener el nombre del médico para mostrarlo en el saludo
$nombre_medico = $_SESSION['nom_usu'] ?? 'Doctor/a'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Médico - Clínica Vitalis</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        /* Estilos base consistentes con tus archivos anteriores */
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            background-color: #0a2a36; /* Fondo oscuro */
            color: #f4f4f4; /* Texto principal claro */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Encabezado */
        header {
            background-color: #071c23;
            color: white;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo-img {
            height: 60px;
            margin-right: 20px;
        }

        header h1 {
            margin: 0;
            font-size: 2em;
        }

        /* Navegación/Enlaces del menú */
        nav {
            background-color: #09576e; /* Un tono de azul oscuro para la barra */
            padding: 10px 0;
            border-bottom: 2px solid #0099cc;
        }

        .nav-links {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s, color 0.3s;
            border-radius: 5px;
            margin: 5px;
        }

        nav a:hover {
            background-color: #0099cc; /* Azul brillante al pasar el ratón */
            color: #071c23;
        }

        /* Contenido principal/Dashboard */
        .dashboard {
            flex-grow: 1;
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background-color: #082129;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            text-align: center;
        }

        .dashboard h2 {
            color: #0099cc;
            font-size: 2.5em;
            margin-bottom: 20px;
            border-bottom: 2px solid #0099cc;
            padding-bottom: 10px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .menu-card {
            background-color: #0f3c4d;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: transform 0.3s, background-color 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            background-color: #124d62;
        }

        .menu-card a {
            text-decoration: none;
            color: white;
            font-size: 1.2em;
            font-weight: 600;
            display: block;
        }

        .menu-card p {
            font-size: 3em;
            margin: 10px 0;
            color: #0099cc;
        }

        /* Botón de cerrar sesión */
        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        /* Footer */
        footer {
            background-color: #071c23;
            color: #ccc;
            text-align: center;
            padding: 15px;
            margin-top: auto;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-container">
            <img src="../../img/vitalis.png" class="logo-img" alt="Logo Vitalis">
            <h1>Menú Principal Médico</h1>
        </div>
        <a href="../../controller/logout.php" class="logout-btn">Cerrar Sesión</a>
    </header>

    <nav>
        <div class="nav-links">
            <a href="medico_menu.php">Inicio</a>
            <a href="../medico/turnos_medico.php">Mis Turnos</a>
            <a href="../medico/pacientes_asignados.php">Mis Pacientes</a>
            <a href="../perfil/perfil_medico.php">Mi Perfil</a>
            <a href="../help.html">Guía y Soporte</a>
        </div>
    </nav>

    <div class="dashboard">
        <h2>Bienvenido/a al Panel de Control, Dr./Dra. <?php echo htmlspecialchars($nombre_medico); ?></h2>
        <p>Selecciona una opción para gestionar tus actividades:</p>
        
        <div class="menu-grid">
            
            <div class="menu-card">
                <p>📅</p>
                <a href="../medico/turnos_medico.php">Consultar Agenda de Turnos</a>
                <small>Ver citas programadas para hoy y próximos días.</small>
            </div>

            <div class="menu-card">
                <p>👤</p>
                <a href="../medico/pacientes_asignados.php">Gestionar Pacientes</a>
                <small>Revisar historial y datos de pacientes asignados.</small>
            </div>

            <div class="menu-card">
                <p>📄</p>
                <a href="../medico/historial_clinico.php">Acceso a Historias Clínicas</a>
                <small>Crear y editar registros clínicos.</small>
            </div>

            <div class="menu-card">
                <p>⚙️</p>
                <a href="../perfil/perfil_medico.php">Actualizar Datos Personales</a>
                <small>Modificar información de contacto y credenciales.</small>
            </div>
            
        </div>
    </div>

    <footer>
        &copy; 2025 Clínica Vitalis. Todos los derechos reservados.
    </footer>

</body>
</html>