<?php
session_start();

if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
}

$cod_med = $_SESSION['cod_usu'];
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Médico';

// Obtener el ID del paciente desde la URL
$paciente_id = isset($_GET['paciente_id']) ? (int)$_GET['paciente_id'] : null;

require_once "../../model/TurnoMedico.php";

$turnoMedicoModel = new TurnoMedico();

// Obtener citas confirmadas o canceladas del paciente
if ($paciente_id) {
    // Obtener las citas del paciente que están confirmadas o canceladas
    $sql = "SELECT
                t.cod_tur,
                t.fecha_tur,
                t.hora_tur,
                t.estado_tur,
                p.nom_usu AS nombre_paciente,
                p.ape_usu AS apellido_paciente,
                s.nom_ser AS nombre_servicio
            FROM
                turnos t
            JOIN
                usuario p ON t.cod_usu = p.cod_usu
            JOIN
                servicios s ON t.cod_ser = s.cod_ser
            WHERE
                t.cod_med = ? AND t.cod_usu = ? AND t.estado_tur IN ('Confirmado', 'Cancelado')
            ORDER BY
                t.fecha_tur DESC, t.hora_tur DESC";

    $conn = $turnoMedicoModel->getConn();

    if ($conn instanceof mysqli) {
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ii", $cod_med, $paciente_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $historiales_medicos = [];
            while ($row = $result->fetch_assoc()) {
                $historiales_medicos[] = [
                    'fecha' => $row['fecha_tur'],
                    'paciente' => $row['nombre_paciente'] . ' ' . $row['apellido_paciente'],
                    'tipo' => $row['nombre_servicio'],
                    'estado' => $row['estado_tur'],
                    'diagnostico' => 'Cita ' . strtolower($row['estado_tur']),
                    'tratamiento' => '-',
                    'notas' => 'Cita programada para el ' . date('d/m/Y', strtotime($row['fecha_tur'])) . ' a las ' . date('H:i', strtotime($row['hora_tur'])),
                    'proxima_cita' => null
                ];
            }
            $stmt->close();
        } else {
            $historiales_medicos = [];
        }
    } else {
        $historiales_medicos = [];
    }
} else {
    $historiales_medicos = [];
}

$total_historiales = count($historiales_medicos);
$pacientes_unicos = count(array_unique(array_column($historiales_medicos, 'paciente')));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historias Clínicas - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #f4f4f4;
            line-height: 1.6;
            min-height: 100vh;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideFromLeft {
            from {
                opacity: 0;
                transform: translateX(-100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }

        header img {
            height: 60px;
            transition: transform 0.3s ease;
        }

        header img:hover {
            transform: scale(1.1);
        }

        header h1 {
            flex-grow: 1;
            text-align: center;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .hero {
            text-align: center;
            padding: 3rem 2rem;
            background: rgba(255,255,255,0.05);
            margin-bottom: 2rem;
            border-radius: 20px;
            margin: 2rem;
            backdrop-filter: blur(10px);
            animation: fadeIn 1s ease-out;
        }

        .hero h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.8);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem;
            margin-top: 0;
        }

        .stat-card {
            background: rgba(255,255,255,0.1);
            padding: 1.5rem;
            border-radius: 20px;
            text-align: center;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
            animation: slideInRight 1s ease-out;
            position: relative;
            overflow: hidden;
        }

        .stat-card:nth-child(odd) {
            animation-delay: 0.2s;
        }

        .stat-card:nth-child(even) {
            animation-delay: 0.4s;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: pulse 0.5s ease;
        }

        .stat-card h3 {
            color: #4facfe;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .stat-card p {
            font-size: 2.5rem;
            font-weight: 700;
            color: #00f2fe;
            margin-bottom: 0.5rem;
        }

        .stat-card .subtitle {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
        }

        .filters-section {
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            animation: fadeIn 1s ease-out;
        }

        .filters-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-group label {
            font-size: 0.9rem;
            color: #00ccff;
            font-weight: 600;
        }

        .filter-input {
            padding: 0.5rem;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 5px;
            background: rgba(0,91,150,0.1);
            color: #f4f4f4;
            font-size: 0.9rem;
        }

        .filter-input:focus {
            outline: none;
            border-color: #00ccff;
            box-shadow: 0 0 0 2px rgba(0,204,255,0.2);
        }

        .btn-new-record {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.3s ease;
        }

        .btn-new-record:hover {
            background: #218838;
            transform: scale(1.05);
        }

        .historiales-section {
            margin: 2rem;
            animation: fadeIn 1s ease-out;
        }

        .historiales-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
        }

        .historial-card {
            background: rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            animation: slideInRight 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .historial-card:nth-child(odd) {
            animation-delay: 0.1s;
        }

        .historial-card:nth-child(even) {
            animation-delay: 0.2s;
        }

        .historial-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(79, 172, 254, 0.1) 0%, rgba(103, 126, 234, 0.1) 100%);
            transition: left 0.5s;
        }

        .historial-card:hover::before {
            left: 100%;
        }

        .historial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border-color: rgba(79, 172, 254, 0.2);
        }

        .historial-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .historial-date {
            font-size: 1.2rem;
            font-weight: 700;
            color: #00ccff;
        }

        .historial-patient {
            font-size: 1rem;
            color: #f4f4f4;
            margin-bottom: 0.5rem;
        }

        .historial-type {
            font-size: 0.9rem;
            color: #ccc;
        }

        .historial-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            padding: 0.5rem;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #ffc107;
        }

        .btn-edit:hover {
            background: #e0a800;
            transform: scale(1.1);
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #c82333;
            transform: scale(1.1);
        }

        .historial-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .content-section {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #00ccff;
            border-bottom: 2px solid #00ccff;
            padding-bottom: 0.5rem;
        }

        .diag-trat-content {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0.5rem 1rem;
            align-items: start;
        }

        .label {
            font-weight: 600;
            color: #f4f4f4;
            min-width: 100px;
        }

        .value {
            color: #ccc;
            line-height: 1.4;
        }

        .notes-section {
            grid-column: 1 / -1;
            margin-top: 1rem;
        }

        .notes-content {
            background: rgba(0,91,150,0.1);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #00ccff;
            margin-top: 0.5rem;
        }

        .no-historiales {
            text-align: center;
            padding: 4rem 2rem;
            color: rgba(255,255,255,0.6);
            animation: fadeIn 1s ease-out;
            grid-column: 1 / -1;
        }

        .no-historiales h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #4facfe;
        }

        .no-historiales p {
            font-size: 1rem;
        }

        .no-historiales i {
            font-size: 4rem;
            opacity: 0.5;
            margin-bottom: 1.5rem;
            color: rgba(79, 172, 254, 0.5);
            animation: pulse 2s ease-in-out infinite;
        }

        nav {
            background: rgba(255,255,255,0.1);
            padding: 1rem 2rem;
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255,255,255,0.1);
            animation: slideInRight 0.5s ease-out;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            margin: 0 0.5rem;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            font-weight: 500;
        }

        nav a:hover, nav a.active {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 172, 254, 0.3);
        }

        /* Mobile Navigation Styles */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .mobile-menu-content {
            position: absolute;
            top: 80px;
            right: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 2rem;
            min-width: 280px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transform: translateY(-20px);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .mobile-menu-overlay.active .mobile-menu-content {
            transform: translateY(0);
            opacity: 1;
        }

        .mobile-nav-menu {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .mobile-nav-menu a {
            color: white !important;
            text-decoration: none;
            padding: 1rem;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            font-weight: 500;
            text-align: center;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .mobile-nav-menu a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .mobile-nav-menu .logout-link {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.3);
        }

        .mobile-nav-menu .logout-link:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        .mobile-nav {
            display: none;
        }

        .mobile-menu-toggle {
            display: none;
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            cursor: pointer;
            padding: 1rem;
            font-size: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background 0.3s ease;
            border-radius: 10px;
            margin: 1rem;
        }

        .mobile-menu-toggle:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-2px);
        }

        .nav-links {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .nav-left, .nav-logout {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        footer {
            background: rgba(0,0,0,0.5);
            color: #ccc;
            text-align: center;
            padding: 1rem;
            position: relative;
            width: 100%;
            backdrop-filter: blur(10px);
        }

        @media (max-width: 1024px) {
            .historiales-container {
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero h2 {
                font-size: 2rem;
            }

            .hero {
                padding: 2rem 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                margin: 1rem;
            }

            .stat-card {
                padding: 1rem;
            }

            .stat-card p {
                font-size: 2rem;
            }

            .filters-section {
                margin: 1rem;
                padding: 1rem;
            }

            .historiales-container {
                grid-template-columns: 1fr;
                margin: 0 1rem;
            }

            .historial-card {
                margin: 0 1rem;
            }

            .mobile-nav {
                display: block;
            }

            .mobile-menu-toggle {
                display: flex;
            }

            nav .nav-links {
                display: none;
            }

            nav a {
                display: block;
                margin: 0.5rem 0;
            }

            .historial-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .diag-trat-content {
                grid-template-columns: 1fr;
                gap: 0.25rem;
            }

            .historial-header {
                flex-direction: column;
                gap: 1rem;
            }

            .historial-actions {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 1.4rem;
            }

            .hero {
                padding: 2rem 1rem;
            }

            .historial-card {
                padding: 1.5rem;
            }

            .btn-action {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>
<body>

<script>
// JavaScript para el menú móvil
function toggleMobileMenu() {
    // Seleccionar o crear el menú móvil
    let mobileMenu = document.querySelector('.mobile-menu-overlay');

    if (!mobileMenu) {
        // Crear el overlay del menú móvil
        mobileMenu = document.createElement('div');
        mobileMenu.className = 'mobile-menu-overlay';
        mobileMenu.innerHTML = `
            <div class="mobile-menu-content">
                <nav class="mobile-nav-menu">
                    <a href="../menus/medico_menu.php">🏠 Inicio</a>
                    <a href="../gestion/medico_turnos.php">📅 Mis Turnos</a>
                    <a href="../gestion/medico_pacientes.php">👥 Mis Pacientes</a>
                    <a href="../gestion/medico_historiales.php">📋 Mis Historias</a>
                    
                    <a href="../../controller/logout.controller.php" class="logout-link">🚪 Cerrar Sesión</a>
                </nav>
            </div>
        `;

        // Agregar evento para cerrar
        mobileMenu.addEventListener('click', function(e) {
            if (e.target === mobileMenu) {
                mobileMenu.remove();
            }
        });

        document.body.appendChild(mobileMenu);

        // Activar después de un pequeño retraso para la animación
        setTimeout(() => mobileMenu.classList.add('active'), 10);
    } else {
        mobileMenu.classList.remove('active');
        setTimeout(() => mobileMenu.remove(), 300);
    }
}

// Inicialización
document.addEventListener('DOMContentLoaded', function() {
    // Ocultar menú móvil en desktop
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    if (mobileToggle && window.innerWidth > 768) {
        mobileToggle.style.display = 'none';
    }
});
</script>

<header>
    <div class="logo-container">
        <img src="../img/clinica_salus.png" class="logo-img" alt="Logo Clínica Salus">
        <h1>Mis Historias Clínicas</h1>
    </div>
    <div class="user-info">
        <i class="fas fa-user-md"></i>
        <span class="user-name" style="display: none;"><?php echo htmlspecialchars($usuario_nombre); ?></span>
        <span class="user-role">Médico</span>
    </div>
</header>

<!-- Navigation -->
<nav>
    <div class="nav-links" id="navLinks">
        <div class="nav-left">
            <a href="../menus/medico_menu.php" class="active">Inicio</a>
            <a href="../gestion/medico_turnos.php">Mis Turnos</a>
            <a href="../gestion/medico_pacientes.php">Mis Pacientes</a>
            <a href="../gestion/medico_historiales.php">Mis Historias</a>
            <a href="../gestion/medico_perfil.php">Mi Perfil</a>
            <a href="../help.html">Guía y Soporte</a>
        </div>
        <div class="nav-logout">
            <a href="../../controller/logout.controller.php">
                <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesión
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Menu Toggle (only visible on mobile) -->
<nav class="mobile-nav">
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
        <i class="fas fa-bars"></i>
        <span>Menú</span>
    </button>
</nav>

    <section>
    <div class="hero">
        <h2>📋 Dr./Dra. <?php echo htmlspecialchars($usuario_nombre); ?></h2>
        <p>Gestión de historias clínicas y evolución de pacientes</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><i class="fas fa-file-medical"></i> Total Historias</h3>
            <p><?php echo $total_historiales; ?></p>
            <div class="subtitle">Registros clínicos totales</div>
        </div>
        <div class="stat-card">
            <h3><i class="fas fa-users"></i> Pacientes con Historia</h3>
            <p><?php echo $pacientes_unicos; ?></p>
            <div class="subtitle">Pacientes únicos</div>
        </div>
    </div>

    <div class="filters-section">
        <h4 style="color: #4facfe; margin-bottom: 1.5rem; font-size: 1.5rem;"><i class="fas fa-filter"></i> Filtros y Búsqueda</h4>
        <div class="filters-container">
            <div class="filter-group">
                <label for="paciente-filter">Paciente:</label>
                <input type="text" id="paciente-filter" class="filter-input" placeholder="Buscar por paciente...">
            </div>
            <div class="filter-group">
                <label for="tipo-filter">Tipo de Consulta:</label>
                <select id="tipo-filter" class="filter-input">
                    <option value="">Todos los tipos</option>
                    <option value="Consulta General">Consulta General</option>
                    <option value="Cardiología">Cardiología</option>
                    <option value="Pediatría">Pediatría</option>
                    <option value="Ginecología">Ginecología</option>
                    <option value="Dermatología">Dermatología</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="fecha-desde">Desde:</label>
                <input type="date" id="fecha-desde" class="filter-input">
            </div>
            <div class="filter-group">
                <label for="fecha-hasta">Hasta:</label>
                <input type="date" id="fecha-hasta" class="filter-input">
            </div>
            <button class="btn-new-record">
                <i class="fas fa-plus"></i> Nuevo Registro
            </button>
        </div>
    </div>

    <div class="historiales-container">
        <?php if (!empty($historiales_medicos)): ?>
            <?php foreach ($historiales_medicos as $historial): ?>
            <div class="historial-card">
                <div class="historial-header">
                    <div>
                        <div class="historial-date"><?php echo htmlspecialchars(date('d/m/Y', strtotime($historial['fecha']))); ?></div>
                        <div class="historial-patient"><?php echo htmlspecialchars($historial['paciente']); ?></div>
                        <div class="historial-type"><?php echo htmlspecialchars($historial['tipo']); ?></div>
                    </div>
                    <div class="historial-actions">
                        <button class="btn-action btn-edit" title="Editar registro">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-action btn-delete" title="Eliminar registro">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>

                <div class="historial-content">
                    <div class="content-section">
                        <div class="section-title">Diagnóstico</div>
                        <div class="value"><?php echo htmlspecialchars($historial['diagnostico']); ?></div>
                    </div>

                    <div class="content-section">
                        <div class="section-title">Tratamiento</div>
                        <div class="value"><?php echo htmlspecialchars($historial['tratamiento']); ?></div>
                    </div>

                    <div class="content-section notes-section">
                        <div class="section-title">Notas Clínicas</div>
                        <div class="notes-content">
                            <div class="value"><?php echo htmlspecialchars($historial['notas']); ?></div>
                        </div>
                    </div>

                    <div class="content-section notes-section">
                        <div class="section-title">Próxima Cita</div>
                        <div class="notes-content">
                            <div class="value"><?php echo htmlspecialchars($historial['proxima_cita'] ? date('d/m/Y', strtotime($historial['proxima_cita'])) : 'No programada'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
        <div class="no-historiales">
            <i class="fas fa-file-medical" style="font-size: 3rem; opacity: 0.5; margin-bottom: 1rem;"></i>
            <h3>No hay historias clínicas</h3>
            <p>No tienes registros médicos para mostrar. Comienza creando un nuevo registro clínico.</p>
        </div>
        <?php endif; ?>
    </div>
    </section>

    <footer>
        <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
    </footer>

<script>
// Funcionalidad de filtros
document.addEventListener('DOMContentLoaded', function() {
    const pacienteFilter = document.getElementById('paciente-filter');
    const tipoFilter = document.getElementById('tipo-filter');
    const fechaDesde = document.getElementById('fecha-desde');
    const fechaHasta = document.getElementById('fecha-hasta');
    const historialCards = document.querySelectorAll('.historial-card');

    function filtrarHistorias() {
        const pacienteText = pacienteFilter.value.toLowerCase();
        const tipoText = tipoFilter.value.toLowerCase();
        const desdeDate = fechaDesde.value ? new Date(fechaDesde.value) : null;
        const hastaDate = fechaHasta.value ? new Date(fechaHasta.value) : null;

        historialCards.forEach(card => {
            const paciente = card.querySelector('.historial-patient').textContent.toLowerCase();
            const tipo = card.querySelector('.historial-type').textContent.toLowerCase();
            const fechaText = card.querySelector('.historial-date').textContent;
            const fechaCard = new Date(fechaText.split('/').reverse().join('-'));

            let mostrar = true;

            if (pacienteText && !paciente.includes(pacienteText)) {
                mostrar = false;
            }

            if (tipoText && !tipo.toLowerCase().includes(tipoText)) {
                mostrar = false;
            }

            if (desdeDate && fechaCard < desdeDate) {
                mostrar = false;
            }

            if (hastaDate && fechaCard > hastaDate) {
                mostrar = false;
            }

            card.style.display = mostrar ? 'block' : 'none';
        });
    }

    pacienteFilter.addEventListener('input', filtrarHistorias);
    tipoFilter.addEventListener('change', filtrarHistorias);
    fechaDesde.addEventListener('change', filtrarHistorias);
    fechaHasta.addEventListener('change', filtrarHistorias);

    // Botón nuevo registro
    document.querySelector('.btn-new-record').addEventListener('click', function() {
        alert('Funcionalidad para crear nuevo registro clínico será implementada próximamente.');
    });

    // Botones de acción
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-edit')) {
            alert('Funcionalidad de edición será implementada próximamente.');
        }
        if (e.target.closest('.btn-delete')) {
            if (confirm('¿Estás seguro de que deseas eliminar este registro clínico?')) {
                alert('Funcionalidad de eliminación será implementada próximamente.');
            }
        }
    });
});
</script>

</body>
</html>
