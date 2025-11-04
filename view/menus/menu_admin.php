<?php
session_start();
require_once "../auth_check.php";

// Verificar que el usuario tenga acceso a esta página
requireRole([1, 4, 5]); // Admin, Auxiliar, Recepcionista

// Obtener información del usuario actual
$usuario = getCurrentUser();
$usuario_nombre = $usuario['name'];
$rol_nombre = $usuario['role_name'];
$isAdmin = getUserRole() == 1;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Administrador - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* BASE Y ESTRUCTURA */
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
            overflow-x: hidden;
        }

        /* HEADER */
        .header {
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

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: white;
            box-shadow: 2px 0 15px rgba(0,0,0,0.1);
            position: fixed;
            left: 0;
            top: 70px;
            bottom: 0;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 999;
        }

        .sidebar-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #005b96 0%, #003f6b 100%);
            color: white;
            text-align: center;
        }

        .sidebar-header h2 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
        }

        .menu-section {
            padding: 1rem 0;
        }

        .menu-title {
            padding: 0.5rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #7f8c8d;
            letter-spacing: 1px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: #2c3e50;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
        }

        .menu-item:hover {
            background: #f8f9fa;
            color: #005b96;
            border-left-color: #005b96;
        }

        .menu-item.active {
            background: #e3f2fd;
            color: #005b96;
            border-left-color: #005b96;
            font-weight: 600;
        }

        .menu-item i {
            width: 24px;
            margin-right: 1rem;
            font-size: 1.1rem;
            text-align: center;
        }

        .menu-text {
            flex: 1;
        }

        .menu-badge {
            background: #e74c3c;
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            margin-left: 280px;
            margin-top: 70px;
            padding: 2rem;
            transition: margin-left 0.3s ease;
        }

        .dashboard-header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .dashboard-header h2 {
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .dashboard-header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon.blue { background: #e3f2fd; color: #2196f3; }
        .stat-icon.green { background: #e8f5e8; color: #4caf50; }
        .stat-icon.orange { background: #fff3e0; color: #ff9800; }
        .stat-icon.red { background: #ffebee; color: #f44336; }

        .stat-info h3 {
            font-size: 1.8rem;
            margin-bottom: 0.25rem;
            color: #2c3e50;
        }

        .stat-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        /* HAMBURGER MENU */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 0.5rem;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 3px;
        }

        /* FOOTER */
        .footer {
            background: white;
            padding: 1.5rem;
            text-align: center;
            color: #7f8c8d;
            border-top: 1px solid #ecf0f1;
            margin-left: 280px;
            transition: margin-left 0.3s ease;
        }

        /* MEDIA QUERIES */
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content,
            .footer {
                margin-left: 0;
            }

            .header h1 {
                font-size: 1.2rem;
            }

            .user-name {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-header {
                padding: 1.5rem;
            }

            .dashboard-header h2 {
                font-size: 1.5rem;
            }
        }

        /* ANIMATIONS */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .stat-card {
            animation: fadeIn 0.6s ease forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="logo-container">
            <div class="hamburger" onclick="toggleSidebar()">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <img src="../img/clinica_salus.png" class="logo-img" alt="Logo Clínica Salus">
            <h1>Panel de Administración</h1>
        </div>
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span class="user-name"><?php echo htmlspecialchars($usuario_nombre); ?></span>
            <span class="user-role">(<?php echo htmlspecialchars($rol_nombre); ?>)</span>
        </div>
    </header>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Menú Principal</h2>
        </div>
        
        <div class="menu-section">
            <div class="menu-title">Gestión Principal</div>
            <?php if ($isAdmin): ?>
            <a href="../gestion/usuarios.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span class="menu-text">Gestión de Usuarios</span>
                <span class="menu-badge">Nuevo</span>
            </a>
            <?php endif; ?>
            <a href="../gestion/turnos.php" class="menu-item">
                <i class="fas fa-calendar-alt"></i>
                <span class="menu-text">Gestión de Turnos</span>
            </a>
            <?php if ($isAdmin): ?>
            <a href="../gestion/servicios.php" class="menu-item">
                <i class="fas fa-heartbeat"></i>
                <span class="menu-text">Gestión de Servicios</span>
            </a>
            <?php endif; ?>
        </div>

        <?php if ($isAdmin): ?>
        <div class="menu-section">
            <div class="menu-title">Configuración</div>
            <a href="../gestion/rol.php" class="menu-item">
                <i class="fas fa-user-shield"></i>
                <span class="menu-text">Gestión de Roles</span>
            </a>
            <a href="../gestion/tipos_identificacion.php" class="menu-item">
                <i class="fas fa-id-card"></i>
                <span class="menu-text">Tipos de Identificación</span>
            </a>
        </div>

        <div class="menu-section">
            <div class="menu-title">Reportes</div>
            <a href="../gestion/reportes.php" class="menu-item">
                <i class="fas fa-chart-bar"></i>
                <span class="menu-text">Reportes y Estadísticas</span>
            </a>
        </div>
        <?php endif; ?>

        <div class="menu-section">
            <div class="menu-title">Sistema</div>
           
            <a href="../menus/nosotros.html" class="menu-item">
                <i class="fas fa-info-circle"></i>
                <span class="menu-text">Nosotros</span>
            </a>
            <a href="../../controller/logout.controller.php" class="menu-item" style="color: #e74c3c;">
                <i class="fas fa-sign-out-alt"></i>
                <span class="menu-text">Cerrar Sesión</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="dashboard-header">
            <h2>Bienvenido al Panel de Administración</h2>
            <p>Administra eficientemente todos los aspectos del sistema clínico</p>
        </div>

        <div class="stats-grid">
            <?php if ($isAdmin): ?>
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>Usuarios</h3>
                    <p>Gestión completa del personal</p>
                </div>
            </div>
            <?php endif; ?>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3>Turnos</h3>
                    <p>Control de citas y agendas</p>
                </div>
            </div>

            <?php if ($isAdmin): ?>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div class="stat-info">
                    <h3>Servicios</h3>
                    <p>Administración de especialidades</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Reportes</h3>
                    <p>Análisis y estadísticas</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        // Cerrar sidebar al hacer clic fuera en móvil
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const hamburger = document.querySelector('.hamburger');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !hamburger.contains(event.target) &&
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });

        // Marcar menú activo basado en la página actual
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const menuItems = document.querySelectorAll('.menu-item');
            
            menuItems.forEach(item => {
                if (item.href.includes(currentPath.split('/').pop())) {
                    item.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
