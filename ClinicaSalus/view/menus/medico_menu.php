<?php
// app/view/menus/medico_menu.php

session_start();
require_once "../auth_check.php";

// Verificar que el usuario tenga acceso a esta página
requireRole([3]); // Solo Médicos

// Obtener información del usuario actual
$usuario = getCurrentUser();
$nombre_medico = $usuario['name'];
$rol_nombre = $usuario['role_name'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Médico - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #2c3e50;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #005b96 0%, #003f6b 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 70px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            height: 50px;
            width: auto;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(255,255,255,0.1);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            backdrop-filter: blur(10px);
        }

        .user-info i {
            font-size: 1.2rem;
        }

        .user-name {
            font-weight: 500;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            opacity: 0.8;
            margin-left: 0.5rem;
        }

        /* Navigation */
        nav {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            z-index: 999;
            padding: 0.75rem 0;
        }

        .nav-links {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left, .nav-logout {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        nav a {
            color: #2c3e50;
            padding: 0.75rem 1.25rem;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        nav a:hover {
            background: #f8f9fa;
            color: #005b96;
        }

        nav a.active {
            background: #e3f2fd;
            color: #005b96;
            font-weight: 600;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: white;
            cursor: pointer;
            padding: 0.5rem;
        }

        /* Main Content */
        .dashboard {
            flex: 1;
            max-width: 1200px;
            margin: 140px auto 2rem;
            padding: 2.5rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
        }

        .dashboard h2 {
            color: #2c3e50;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .dashboard p {
            color: #7f8c8d;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 3rem;
            line-height: 1.6;
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .menu-card {
            background: white;
            border: 1px solid #ecf0f1;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .menu-card p {
            font-size: 3rem;
            margin: 1rem 0;
            color: #005b96;
        }

        .menu-card a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            display: block;
            margin-bottom: 0.5rem;
        }

        .menu-card a:hover {
            color: #005b96;
        }

        .menu-card small {
            color: #7f8c8d;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Footer */
        footer {
            background: white;
            padding: 1.5rem;
            text-align: center;
            color: #7f8c8d;
            border-top: 1px solid #ecf0f1;
            margin-top: auto;
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }

            .nav-links {
                position: fixed;
                top: 70px;
                left: 0;
                right: 0;
                background: white;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                flex-direction: column;
                gap: 0;
                padding: 2rem;
                transform: translateY(-100%);
                transition: transform 0.3s ease;
                max-height: calc(100vh - 70px);
                overflow-y: auto;
            }

            .nav-links.active {
                transform: translateY(0);
            }

            .nav-left {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
            }

            .nav-logout {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                border-top: 1px solid #ecf0f1;
                padding-top: 1rem;
                margin-top: 1rem;
            }

            nav a {
                width: 100%;
                text-align: center;
                padding: 1rem;
                margin: 0.25rem 0;
            }

            .dashboard {
                margin: 100px 1rem 2rem;
                padding: 1.5rem;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 1.2rem;
            }

            .user-name {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo-container">
            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
            <img src="../img/clinica_salus.png" class="logo-img" alt="Logo Clínica Salus">
            <h1>Panel Médico</h1>
        </div>
        <div class="user-info">
            <i class="fas fa-user-md"></i>
            <span class="user-name"><?php echo htmlspecialchars($nombre_medico); ?></span>
            <span class="user-role">(<?php echo htmlspecialchars($rol_nombre); ?>)</span>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="nav-links" id="navLinks">
            <div class="nav-left">
                <a href="medico_menu.php" class="active">Inicio</a>
                <a href="../gestion/medico_turnos.php">Mis Turnos</a>
                <a href="../gestion/medico_pacientes.php">Mis Pacientes</a>


            </div>
            <div class="nav-logout">
                <a href="../../controller/logout.controller.php">
                    <i class="fas fa-sign-out-alt"></i>
                    Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="dashboard">
        <h2>Bienvenido/a al Panel de Control, Dr./Dra. <?php echo htmlspecialchars($nombre_medico); ?></h2>
        <p>Selecciona una opción para gestionar tus actividades médicas:</p>

        <div class="menu-grid">
            <div class="menu-card">
                <p><i class="fas fa-calendar-check"></i></p>
                <a href="../gestion/medico_turnos.php">Consultar Agenda de Turnos</a>
                <small>Ver todas tus citas programadas para hoy y próximos días, con detalles de pacientes y horarios.</small>
            </div>

            <div class="menu-card">
                <p><i class="fas fa-users"></i></p>
                <a href="../gestion/medico_pacientes.php">Gestionar Pacientes</a>
                <small>Acceder al historial médico completo y datos de pacientes asignados a tu cuidado.</small>
            </div>

            <div class="menu-card">
                <p><i class="fas fa-file-medical"></i></p>
                <a href="../gestion/medico_historiales.php">Acceso a Historias Clínicas</a>
                <small>Crear, editar y consultar registros clínicos y evolución de pacientes.</small>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
    </footer>

    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navLinks = document.getElementById('navLinks');
            const mobileToggle = document.querySelector('.mobile-menu-toggle');

            if (window.innerWidth <= 768 &&
                !navLinks.contains(event.target) &&
                !mobileToggle.contains(event.target) &&
                navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
            }
        });

        // Mark active menu item
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const menuLinks = document.querySelectorAll('.nav-links a');

            menuLinks.forEach(link => {
                link.classList.remove('active');
                if (link.href.includes(currentPath.split('/').pop())) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
