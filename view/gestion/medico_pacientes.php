<?php
session_start();

if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
}

$cod_med = $_SESSION['cod_usu'];
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Médico';

require_once "../../model/TurnoMedico.php";

$turnoMedicoModel = new TurnoMedico();

// Obtener pacientes asignados al médico
$pacientes = $turnoMedicoModel->obtenerPacientesAsignados($cod_med);

$total_pacientes = count($pacientes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pacientes - Clínica Salus</title>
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

        header h1 {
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

        /* Main Container */
        .container {
            margin-top: 140px;
            padding: 2rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Hero Section */
        .hero {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
            margin-bottom: 2rem;
        }

        .hero h2 {
            color: #2c3e50;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .hero p {
            color: #7f8c8d;
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Stats Grid */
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            color: #005b96;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .stat-card p {
            font-size: 2rem;
            font-weight: 700;
            color: #005b96;
            margin-bottom: 0.5rem;
        }

        .stat-card .subtitle {
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        /* Pacientes Section */
        .pacientes-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            padding: 2rem;
        }

        .pacientes-section h3 {
            color: #005b96;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-container {
            background: white;
            border-radius: 8px;
            overflow-x: auto;
            border: 1px solid #ecf0f1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        table th, table td {
            padding: 1rem 0.75rem;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }

        table th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.8rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        table td {
            color: #2c3e50;
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        .paciente-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .paciente-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #005b96;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .paciente-details {
            flex: 1;
            min-width: 0;
        }

        .paciente-nombre {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.25rem;
        }

        .paciente-id {
            font-size: 0.75rem;
            color: #7f8c8d;
        }

        .edad-genero {
            font-size: 0.85rem;
            color: #5a6268;
        }

        .edad-genero div {
            margin-bottom: 0.25rem;
        }

        .contacto-info {
            font-size: 0.85rem;
            color: #5a6268;
        }

        .contacto-info div {
            margin-bottom: 0.25rem;
        }

        .turnos-info {
            text-align: center;
            font-size: 0.85rem;
            color: #005b96;
            font-weight: 600;
        }

        .acciones {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-accion {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            transition: all 0.3s ease;
        }

        .btn-historial {
            background: #28a745;
        }

        .btn-historial:hover {
            background: #218838;
            transform: translateY(-1px);
        }

        .btn-perfil {
            background: #007bff;
        }

        .btn-perfil:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }

        .no-pacientes {
            text-align: center;
            padding: 4rem 2rem;
            color: #7f8c8d;
        }

        .no-pacientes h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #005b96;
        }

        .no-pacientes p {
            font-size: 1rem;
        }

        .no-pacientes i {
            font-size: 3rem;
            opacity: 0.5;
            margin-bottom: 1.5rem;
            color: #005b96;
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

            .container {
                margin-top: 100px;
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .pacientes-section {
                padding: 1rem;
            }

            table {
                font-size: 0.8rem;
            }

            table th, table td {
                padding: 0.75rem 0.5rem;
            }

            .paciente-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .acciones {
                flex-direction: column;
                gap: 0.5rem;
            }

            .btn-accion {
                width: 100%;
                justify-content: center;
                padding: 0.8rem;
            }

            .user-name {
                display: none;
            }
        }
    </style>
</head>
<body>

<script>
// JavaScript para el menú móvil
function toggleMobileMenu() {
    const navLinks = document.getElementById('navLinks');
    if (navLinks) navLinks.classList.toggle('active');
}

// Ocultar móvil en pantallas grandes por defecto
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded');
});
</script>

<header>
    <div class="logo-container">
        <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </button>
        <img src="../img/clinica_salus.png" class="logo-img" alt="Logo Clínica Salus">
        <h1>Mis Pacientes</h1>
    </div>
    <div class="user-info">
        <i class="fas fa-user-md"></i>
        <span class="user-name"><?php echo htmlspecialchars($usuario_nombre); ?></span>
        <span class="user-role">Médico</span>
    </div>
</header>

<!-- Navigation -->
<nav>
    <div class="nav-links" id="navLinks">
        <div class="nav-left">
            <a href="../menus/medico_menu.php">Inicio</a>
            <a href="../gestion/medico_turnos.php">Mis Turnos</a>
            <a href="../gestion/medico_pacientes.php" class="active">Mis Pacientes</a>
           
        </div>
        <div class="nav-logout">
            <a href="../../controller/logout.controller.php">
                <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesión
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="hero">
        <h2>👨‍⚕️ Dr./Dra. <?php echo htmlspecialchars($usuario_nombre); ?></h2>
        <p>Gestión de pacientes asignados a tu cuidado médico</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><i class="fas fa-users"></i> Total Pacientes</h3>
            <p><?php echo $total_pacientes; ?></p>
            <div class="subtitle">Asignados a tu cuidado</div>
        </div>
        <div class="stat-card">
            <h3><i class="fas fa-user-check"></i> Pacientes Activos</h3>
            <p><?php echo $total_pacientes; ?></p>
            <div class="subtitle">Con actividad reciente</div>
        </div>
    </div>

    <div class="pacientes-section">
        <h3><i class="fas fa-user-md"></i> Pacientes Asignados</h3>

        <?php if (!empty($pacientes)): ?>
        <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Información Personal</th>
                    <th>Contacto</th>
                    <th>Citas</th>
                    <th>Última Cita</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pacientes as $paciente): ?>
                <?php
                    // Calcular edad
                    $fecha_nac = new DateTime($paciente['fech_nac_usu']);
                    $hoy = new DateTime();
                    $edad = $hoy->diff($fecha_nac)->y;

                    // Determinar mayoría de edad
                    $es_mayor = $edad >= 18;
                ?>
                <tr>
                    <td class="paciente-info">
                        <div class="paciente-avatar">
                            <?php echo strtoupper(substr($paciente['nom_usu'], 0, 1) . substr($paciente['ape_usu'], 0, 1)); ?>
                        </div>
                        <div class="paciente-details">
                            <div class="paciente-nombre"><?php echo htmlspecialchars($paciente['nom_usu'] . ' ' . $paciente['ape_usu']); ?></div>
                            <div class="paciente-id">ID: <?php echo htmlspecialchars($paciente['numId_usu']); ?></div>
                        </div>
                    </td>
                    <td class="edad-genero">
                        <div><strong>Edad:</strong> <?php echo $edad; ?> años</div>
                        <?php if (!$es_mayor): ?>
                        <div><strong>Menor de edad</strong></div>
                        <?php endif; ?>
                        <div><strong>Género:</strong> <?php echo htmlspecialchars($paciente['gen_usu'] ?? 'No especificado'); ?></div>
                    </td>
                    <td class="contacto-info">
                        <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($paciente['tel_usu'] ?? 'No registrado'); ?></div>
                        <div><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($paciente['ema_usu'] ?? 'No registrado'); ?></div>
                    </td>
                    <td class="turnos-info">
                        <div><?php echo $paciente['total_turnos']; ?> citas</div>
                    </td>
                    <td class="turnos-info">
                        <div><?php echo htmlspecialchars($paciente['ultimo_turno'] ?: 'Sin citas'); ?></div>
                    </td>
                    <td class="acciones">
                        <a href="medico_historiales.php?paciente_id=<?php echo urlencode($paciente['cod_usu']); ?>" class="btn-accion btn-historial" title="Ver citas confirmadas o canceladas">
                            <i class="fas fa-file-medical"></i> Citas Pasadas
                        </a>
                        <a href="#" class="btn-accion btn-perfil" title="Ver perfil completo">
                            <i class="fas fa-user"></i> Perfil
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-pacientes">
            <i class="fas fa-users"></i>
            <h3>No hay pacientes asignados</h3>
            <p>No tienes pacientes asignados en este momento.</p>
        </div>
        <?php endif; ?>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
</footer>
</body>
</html>
