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

// Obtener los turnos futuros (hoy y próximos días)
$turnosFuturos = $turnoMedicoModel->obtenerTurnosFuturos($cod_med);

// Obtener próxima cita
$proximaCita = $turnoMedicoModel->obtenerProximaCita($cod_med);

// Cantidad de citas hoy
$totalCitasHoy = $turnoMedicoModel->getTotalCitasHoy($cod_med);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Agenda de Turnos - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        /* Agenda Section */
        .agenda-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            padding: 2rem;
        }

        .agenda-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .agenda-header h3 {
            color: #005b96;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filtro-date {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .filtro-date input {
            padding: 0.5rem 1rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: white;
            color: #2c3e50;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .filtro-date input:focus {
            outline: none;
            border-color: #005b96;
            box-shadow: 0 0 0 2px rgba(0,91,150,0.1);
        }

        /* Citas Container */
        .citas-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .cita-card {
            background: white;
            border: 1px solid #ecf0f1;
            border-radius: 12px;
            padding: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .cita-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .cita-card.today {
            border-left: 4px solid #28a745;
        }

        .cita-card.tomorrow {
            border-left: 4px solid #ffc107;
        }

        .cita-date {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .cita-date .date {
            font-size: 0.85rem;
            font-weight: 600;
            color: #005b96;
            background: #e3f2fd;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
        }

        .cita-date .time {
            font-size: 1.1rem;
            font-weight: 700;
            color: #005b96;
        }

        .cita-paciente h4 {
            color: #2c3e50;
            margin-bottom: 0.3rem;
            font-size: 1rem;
        }

        .cita-paciente .servicio {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .cita-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #005b96;
            color: white;
        }

        .btn-primary:hover {
            background: #003f6b;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }

        /* No Citas */
        .no-citas {
            text-align: center;
            padding: 4rem 2rem;
            color: #7f8c8d;
            grid-column: 1 / -1;
        }

        .no-citas h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .no-citas p {
            font-size: 1rem;
            margin-bottom: 1.5rem;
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
        @media (max-width: 1024px) {
            .citas-container {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
        }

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

            .agenda-header {
                flex-direction: column;
                align-items: stretch;
            }

            .filtro-date {
                justify-content: center;
            }

            .hero h2 {
                font-size: 1.5rem;
            }

            .citas-container {
                grid-template-columns: 1fr;
            }

            .user-name {
                display: none;
            }
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideInUp 0.4s ease;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f8f9fa;
        }

        .modal-header h3 {
            color: #005b96;
            margin: 0;
            font-size: 1.8rem;
        }

        .close {
            color: #999;
            float: right;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #005b96;
        }

        .detalles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .detalles-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #005b96;
        }

        .detalles-section h4 {
            color: #005b96;
            margin: 0 0 1rem 0;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detalles-section p {
            margin: 0.5rem 0;
            color: #2c3e50;
            line-height: 1.6;
        }

        .detalles-section p strong {
            color: #005b96;
            font-weight: 600;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #ecf0f1;
        }

        .modal-footer .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .modal-content {
                margin: 2rem 1rem;
                padding: 1rem;
                max-width: none;
                width: auto;
            }

            .detalles-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .modal-footer {
                flex-direction: column;
            }

            .modal-footer .btn {
                width: 100%;
                text-align: center;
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
        <h1>Mi Agenda Médica</h1>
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
            <a href="../gestion/medico_turnos.php" class="active">Mis Turnos</a>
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

<div class="container">
    <div class="hero">
        <h2>📅 Mi Agenda Médica</h2>
        <p>Ve todas tus citas programadas para hoy y los próximos días con detalles completos de pacientes y horarios.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><i class="fas fa-calendar-day"></i> Citas Hoy</h3>
            <p><?php echo $totalCitasHoy; ?></p>
            <div class="subtitle">Programadas para hoy</div>
        </div>

        <?php if ($proximaCita): ?>
        <div class="stat-card">
            <h3><i class="fas fa-clock"></i> Próxima Cita</h3>
            <p><?php echo date('H:i', strtotime($proximaCita->hora_tur)); ?></p>
            <div class="subtitle"><?php echo date('d/m/Y', strtotime($proximaCita->fecha_tur)); ?> - <?php echo htmlspecialchars($proximaCita->nombre_paciente . ' ' . $proximaCita->apellido_paciente); ?></div>
        </div>
        <?php else: ?>
        <div class="stat-card">
            <h3><i class="fas fa-clock"></i> Próxima Cita</h3>
            <p>--</p>
            <div class="subtitle">Sin citas próximas</div>
        </div>
        <?php endif; ?>

        <div class="stat-card">
            <h3><i class="fas fa-user-md"></i> Médico</h3>
            <p><?php echo htmlspecialchars($usuario_nombre); ?></p>
            <div class="subtitle">Sesión activa</div>
        </div>
    </div>

    <div class="agenda-section">
        <div class="agenda-header">
            <h3><i class="fas fa-calendar-alt"></i> Agenda de Turnos</h3>
            <div class="filtro-date">
                <span><i class="fas fa-filter"></i> Filtro:</span>
                <input type="date" id="dateFilter" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" onchange="filterAppointments()">
            </div>
        </div>

        <div class="citas-container">
            <?php if ($turnosFuturos && count($turnosFuturos) > 0): ?>
                <?php
                $today = date('Y-m-d');
                $tomorrow = date('Y-m-d', strtotime('+1 day'));

                foreach ($turnosFuturos as $turno):
                    $fechaTurno = $turno->fecha_tur;
                    $horaTurno = $turno->hora_tur;
                    $paciente = htmlspecialchars($turno->nombre_paciente . ' ' . $turno->apellido_paciente);
                    $servicio = htmlspecialchars($turno->nombre_servicio);
                    $fechaFormateada = date('d/m/Y', strtotime($fechaTurno));
                    $horaFormateada = date('H:i', strtotime($horaTurno));

                    $cardClass = '';
                    if ($fechaTurno === $today) {
                        $cardClass = 'today';
                    } elseif ($fechaTurno === $tomorrow) {
                        $cardClass = 'tomorrow';
                    }

                    $fechaSpan = '';
                    if ($fechaTurno === $today) {
                        $fechaSpan = 'HOY';
                    } elseif ($fechaTurno === $tomorrow) {
                        $fechaSpan = 'MAÑANA';
                    } else {
                        $diasSemana = array(
                            'Monday' => 'LUNES',
                            'Tuesday' => 'MARTES',
                            'Wednesday' => 'MIÉRCOLES',
                            'Thursday' => 'JUEVES',
                            'Friday' => 'VIERNES',
                            'Saturday' => 'SÁBADO',
                            'Sunday' => 'DOMINGO'
                        );
                        $diaIngles = date('l', strtotime($fechaTurno));
                        $diaEspanol = isset($diasSemana[$diaIngles]) ? $diasSemana[$diaIngles] : $diaIngles;
                        $fechaSpan = $diaEspanol . ' ' . $fechaFormateada;
                    }
                ?>
                <div class="cita-card <?php echo $cardClass; ?>" data-date="<?php echo $fechaTurno; ?>">
                    <div class="cita-date">
                        <span class="date"><?php echo $fechaSpan; ?></span>
                        <span class="time"><?php echo $horaFormateada; ?> hs</span>
                    </div>
                    <div class="cita-paciente">
                        <h4><?php echo $paciente; ?></h4>
                        <div class="servicio"><?php echo $servicio; ?></div>
                    </div>
                    <div class="cita-actions">
                        <a href="#" class="btn btn-primary" onclick="verDetalles('<?php echo $turno->cod_tur; ?>')">
                            <i class="fas fa-eye"></i> Ver Detalles
                        </a>
                        <a href="#" class="btn btn-secondary" onclick="gestionarCita('<?php echo $turno->cod_tur; ?>')">
                            <i class="fas fa-tools"></i> Gestionar
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-citas">
                    <h3><i class="fas fa-calendar-times"></i> Sin Citas Próximas</h3>
                    <p>No tienes citas programadas para los próximos días.</p>
                    <p style="margin-top: 1rem;">
                        <a href="../gestion/turnos.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Programar Nueva Cita
                        </a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal para detalles del turno -->
<div id="modalDetalles" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-calendar-check"></i> Detalles del Turno</h3>
            <span class="close" onclick="cerrarModal()">&times;</span>
        </div>

        <div id="modalContent" class="modal-body">
            <!-- El contenido se cargará aquí dinámicamente -->
        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="cerrarModal()">Cerrar</button>
        </div>
    </div>
</div>

<!-- Modal para gestionar turno -->
<div id="modalGestion" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-tools"></i> Gestionar Turno</h3>
            <span class="close" onclick="cerrarModalGestion()">&times;</span>
        </div>

        <div class="modal-body">
            <p style="text-align: center; margin-bottom: 2rem;">¿Qué acción deseas realizar con esta cita?</p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <button class="btn btn-success" onclick="marcarCompletada()" style="background: #28a745; color: white;">
                    <i class="fas fa-check"></i> Marcar como Completada
                </button>
                <button class="btn btn-danger" onclick="cancelarCita()">
                    <i class="fas fa-times"></i> Cancelar Cita
                </button>
                <button class="btn btn-secondary" onclick="cerrarModalGestion()">
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
</footer>

<script>
// Función para cerrar el modal
function cerrarModal() {
    const modal = document.getElementById('modalDetalles');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Función para filtrar citas por fecha
function filterAppointments() {
    const dateFilter = document.getElementById('dateFilter').value;
    const cards = document.querySelectorAll('.cita-card');

    cards.forEach(card => {
        const cardDate = card.getAttribute('data-date');
        if (dateFilter === '' || cardDate === dateFilter) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Función para ver detalles de la cita
function verDetalles(codTur) {
    const modal = document.getElementById('modalDetalles');
    const modalContent = document.getElementById('modalContent');

    // Mostrar cargando
    modalContent.innerHTML = '<div style="text-align: center; padding: 2rem;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #005b96;"></i><br><br>Cargando detalles...</div>';
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';

    // Hacer llamada AJAX
    fetch('../../controller/medico_turnos.controller.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'cod_tur=' + encodeURIComponent(codTur)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.detalles) {
            const detalles = data.detalles;

            modalContent.innerHTML = `
                <div class="detalles-grid">
                    <div class="detalles-section">
                        <h4><i class="fas fa-calendar-alt"></i> Información del Turno</h4>
                        <p><strong>ID Turno:</strong> ${detalles.id_turno}</p>
                        <p><strong>Fecha:</strong> ${detalles.fecha}</p>
                        <p><strong>Hora:</strong> ${detalles.hora}</p>
                        <p><strong>Estado:</strong> ${detalles.estado}</p>
                    </div>

                    <div class="detalles-section">
                        <h4><i class="fas fa-user"></i> Información del Paciente</h4>
                        <p><strong>Nombre:</strong> ${detalles.paciente.nombre}</p>
                        <p><strong>Identificación:</strong> ${detalles.paciente.identificacion}</p>
                        <p><strong>Edad:</strong> ${detalles.paciente.edad}</p>
                        <p><strong>Género:</strong> ${detalles.paciente.genero}</p>
                        <p><strong>Teléfono:</strong> ${detalles.paciente.telefono}</p>
                        <p><strong>Email:</strong> ${detalles.paciente.email}</p>
                    </div>

                    <div class="detalles-section">
                        <h4><i class="fas fa-user-md"></i> Información del Médico</h4>
                        <p><strong>Médico:</strong> ${detalles.medico.nombre}</p>
                    </div>

                    <div class="detalles-section">
                        <h4><i class="fas fa-stethoscope"></i> Servicio</h4>
                        <p><strong>Servicio:</strong> ${detalles.servicio.nombre}</p>
                        <p><strong>Descripción:</strong> ${detalles.servicio.descripcion}</p>
                        <p><strong>Modalidad:</strong> ${detalles.servicio.modalidad}</p>
                        <p><strong>Especialidad:</strong> ${detalles.servicio.especialidad}</p>
                        <p><strong>Sede:</strong> ${detalles.servicio.sede}</p>
                    </div>
                </div>
            `;
        } else {
            modalContent.innerHTML = '<div style="text-align: center; padding: 2rem; color: #dc3545;"><i class="fas fa-exclamation-triangle" style="font-size: 2rem;"></i><br><br>' + (data.error || 'Error al cargar los detalles') + '</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        modalContent.innerHTML = '<div style="text-align: center; padding: 2rem; color: #dc3545;"><i class="fas fa-exclamation-triangle" style="font-size: 2rem;"></i><br><br>Error al cargar los detalles del turno.</div>';
    });

    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        if (event.target === modal) {
            cerrarModal();
        }
    }
}

// Cerrar modal de gestión al hacer clic fuera
function closeGestionModalOnClick(event) {
    const modal = document.getElementById('modalGestion');
    if (event.target === modal) {
        cerrarModalGestion();
    }
}

// Agregar listener para cerrar modal de gestión
window.addEventListener('click', closeGestionModalOnClick);

// Función para gestionar cita (abrir modal)
function gestionarCita(codTur) {
    window.currentCodTur = codTur;
    const modal = document.getElementById('modalGestion');
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Función para cerrar modal de gestión
function cerrarModalGestion() {
    const modal = document.getElementById('modalGestion');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Función para cancelar cita
function cancelarCita() {
    cerrarModalGestion();
    const codTur = window.currentCodTur;
    alert('Procesando la cancelación...');
    // Enviar petición AJAX para cancelar
    fetch('../../controller/medico_turnos.controller.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'cod_tur=' + encodeURIComponent(codTur) + '&accion=cancelar'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Turno cancelado exitosamente');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'No se pudo cancelar el turno'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al procesar la solicitud de cancelación');
    });
}

// Función para marcar como completada
function marcarCompletada() {
    cerrarModalGestion();
    const codTur = window.currentCodTur;
    alert('Marcando como completado...');
    // Enviar petición AJAX para completar
    fetch('../../controller/medico_turnos.controller.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'cod_tur=' + encodeURIComponent(codTur) + '&accion=completar'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Turno marcado como completado exitosamente');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'No se pudo completar el turno'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al procesar la solicitud de completar');
    });
}
</script>
