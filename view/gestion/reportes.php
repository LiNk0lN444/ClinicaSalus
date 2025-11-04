<?php
session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: ../login.php");
    exit();
}

// Incluir archivos necesarios
require_once "../../coneccion/conexion.php";
require_once "../../model/gestion.usuarios.php";
require_once "../../model/gestion.turnos.php";
require_once "../../model/gestion.servicios.php";

// Función para obtener estadísticas generales
function obtenerEstadisticas() {
    $conexion = conectarBD();

    $estadisticas = [];

    try {
        // Total de usuarios por rol
        $sql = "SELECT r.nom_rol, COUNT(u.cod_usu) as total
                FROM rol r
                LEFT JOIN usuario u ON r.cod_rol = u.cod_rol
                GROUP BY r.cod_rol, r.nom_rol
                ORDER BY total DESC";
        $resultado = $conexion->query($sql);
        $estadisticas['usuarios_por_rol'] = $resultado->fetch_all(MYSQLI_ASSOC);

        // Total de turnos por estado
        $sql = "SELECT estado_tur, COUNT(*) as total
                FROM turnos
                GROUP BY estado_tur
                ORDER BY total DESC";
        $resultado = $conexion->query($sql);
        $estadisticas['turnos_por_estado'] = $resultado->fetch_all(MYSQLI_ASSOC);

        // Total de turnos por servicio
        $sql = "SELECT s.nom_ser, COUNT(t.cod_tur) as total
                FROM servicios s
                LEFT JOIN turnos t ON s.cod_ser = t.cod_ser
                GROUP BY s.cod_ser, s.nom_ser
                ORDER BY total DESC";
        $resultado = $conexion->query($sql);
        $estadisticas['turnos_por_servicio'] = $resultado->fetch_all(MYSQLI_ASSOC);

        // Turnos programados para hoy
        $hoy = date('Y-m-d');
        $sql = "SELECT COUNT(*) as total_hoy
                FROM turnos
                WHERE fecha_tur = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $hoy);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        $estadisticas['turnos_hoy'] = $fila['total_hoy'];

        // Turnos programados para esta semana
        $inicio_semana = date('Y-m-d', strtotime('monday this week'));
        $fin_semana = date('Y-m-d', strtotime('sunday this week'));
        $sql = "SELECT COUNT(*) as total_semana
                FROM turnos
                WHERE fecha_tur BETWEEN ? AND ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $inicio_semana, $fin_semana);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        $estadisticas['turnos_semana'] = $fila['total_semana'];

        // Turnos programados para este mes
        $inicio_mes = date('Y-m-01');
        $fin_mes = date('Y-m-t');
        $sql = "SELECT COUNT(*) as total_mes
                FROM turnos
                WHERE fecha_tur BETWEEN ? AND ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $inicio_mes, $fin_mes);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        $estadisticas['turnos_mes'] = $fila['total_mes'];

        $stmt->close();

    } catch (Exception $e) {
        error_log("Error al obtener estadísticas: " . $e->getMessage());
        $estadisticas = [];
    }

    $conexion->close();
    return $estadisticas;
}

// Obtener estadísticas
$estadisticas = obtenerEstadisticas();

// Función para formatear números
function formatearNumero($numero) {
    return number_format($numero, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Estadísticas - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <style>
        :root {
            --color-primary: #005b96;
            --color-secondary: #003f6b;
            --color-accent: #007acc;
            --color-success: #28a745;
            --color-warning: #ffc107;
            --color-danger: #dc3545;
            --color-info: #17a2b8;
            --color-light: #f8f9fa;
            --color-white: #ffffff;
            --color-gray-100: #f8f9fa;
            --color-gray-200: #e9ecef;
            --color-gray-300: #dee2e6;
            --color-gray-400: #adb5bd;
            --color-gray-500: #6c757d;
            --color-gray-600: #495057;
            --color-gray-700: #343a40;
            --color-gray-800: #212529;
            --color-text: #2c3e50;
            --color-text-light: #6c757d;
            --gradient-primary: linear-gradient(135deg, #005b96 0%, #003f6b 100%);
            --gradient-success: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            --gradient-warning: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            --gradient-info: linear-gradient(135deg, #17a2b8 0%, #009adc 100%);
            --gradient-warm: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
            --shadow-md: 0 4px 15px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.15);
            --shadow-xl: 0 20px 50px rgba(0,0,0,0.2);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --border-radius-lg: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient-warm);
            color: var(--color-text);
            line-height: 1.6;
            overflow-x: hidden;
            min-height: 100vh;
            animation: fadeIn 0.6s ease-out;
        }

        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 80px;
            animation: slideDown 0.6s ease-out;
        }

        header nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        header h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--color-primary);
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInScale 0.8s ease-out 0.2s both;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        header nav img {
            height: 60px;
            width: auto;
            transition: var(--transition);
            animation: fadeInScale 0.8s ease-out;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
        }

        header nav img:hover {
            transform: scale(1.05);
        }

        header nav a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
            padding: 0.75rem 1.25rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
            background: rgba(0, 91, 150, 0.1);
        }

        header nav a:hover {
            background: var(--color-primary);
            color: var(--color-white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 120px 2rem 4rem;
            display: grid;
            gap: 4rem;
        }

        .page-section {
            background: var(--color-white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 3rem;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out;
        }

        .page-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .page-section:hover::before {
            transform: scaleX(1);
        }

        .section-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-header h2 {
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 700;
            color: var(--color-primary);
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease-out;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--color-white);
            padding: 2.5rem;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            animation: fadeInUp 1s ease-out;
            cursor: pointer;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            top: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(0, 91, 150, 0.05) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .stat-card:hover::after {
            transform: translateX(100%);
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 1.5rem;
            box-shadow: var(--shadow-md);
        }

        .stat-number {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            color: var(--color-primary);
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            line-height: 1;
        }

        .stat-label {
            font-size: 1.1em;
            color: var(--color-text-light);
            font-weight: 500;
        }

        .chart-container {
            background: var(--color-white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
            margin-bottom: 2rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out;
        }

        .chart-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
        }

        .chart-container:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(0, 91, 150, 0.2);
        }

        .table-container {
            background: var(--color-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: fadeInUp 1s ease-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1.25rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--color-gray-200);
            vertical-align: middle;
        }

        th {
            background: var(--gradient-primary);
            color: var(--color-white);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            padding: 1.5rem 1rem;
        }

        tbody tr {
            transition: var(--transition);
        }

        tbody tr:hover {
            background: rgba(0, 91, 150, 0.05);
            transform: translateX(5px);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            background: var(--gradient-primary);
            color: var(--color-white);
            text-decoration: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        .back-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.3);
            transition: left 0.4s ease;
            z-index: -1;
        }

        .back-button:hover::before {
            left: 100%;
        }

        .no-data {
            text-align: center;
            color: var(--color-text-light);
            font-style: italic;
            padding: 3rem 2rem;
            background: var(--color-gray-100);
            border-radius: var(--border-radius);
            margin: 2rem 0;
        }

        .no-data-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .system-info-table {
            background: rgba(0, 91, 150, 0.05);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .system-info-table th, .system-info-table td {
            border-bottom: 1px solid rgba(0, 91, 150, 0.1);
            padding: 1.5rem;
        }

        .system-info-table th {
            background: rgba(0, 91, 150, 0.1);
            color: var(--color-primary);
            font-weight: 600;
            white-space: nowrap;
        }

        .system-info-table td {
            color: var(--color-text);
            background: var(--color-white);
        }

        .status-operative {
            color: var(--color-success);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .container {
                padding: 90px 0.75rem 2rem;
                gap: 1.5rem;
            }

            .page-section {
                padding: 1.5rem;
            }

            .section-header h2 {
                font-size: 1.8rem;
                flex-direction: column;
                gap: 0.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1rem;
                margin-bottom: 1rem;
            }

            .chart-container {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.3rem;
                justify-content: center;
            }

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 0.75rem 0.5rem;
            }

            .back-button {
                font-size: 0.9rem;
                padding: 0.8rem 1.5rem;
            }

            header nav h1 {
                font-size: 1.4rem;
            }

            header nav img {
                width: 100px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .container {
                padding: 100px 1rem 3rem;
                gap: 2rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .page-section {
                padding: 2rem;
            }

            .section-title {
                justify-content: flex-start;
                font-size: 1.4rem;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
            }

            .container {
                gap: 2.5rem;
            }
        }

        @media (min-width: 1025px) and (max-width: 1440px) {
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                gap: 2.5rem;
            }
        }

        @media (min-width: 1441px) {
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                gap: 3rem;
            }
        }

        /* Print Styles */
        @media print {
            header, .back-button {
                display: none !important;
            }

            .page-section {
                box-shadow: none;
                border: 1px solid #ddd;
                page-break-inside: avoid;
                margin-bottom: 2rem;
            }

            body {
                background: white !important;
            }

            .stat-card, .chart-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="hi">
            <img src="../img/clinica_salus.png" alt="Logo Clínica Salus">
            <h1>📊 Reportes y Estadísticas</h1>
            <a href="../menus/menu_admin.php" title="Volver al Menú"><i class="fas fa-arrow-left"></i> Menú</a>
        </nav>
    </header>

    <div class="container">
        <div class="page-section">
            <div class="section-header">
                <h2>DASHBOARD DE ESTADÍSTICAS</h2>
                <p>Visión general del rendimiento de la Clínica Salus</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-number"><?php echo formatearNumero($estadisticas['turnos_hoy'] ?? 0); ?></div>
                    <div class="stat-label">Turnos Programados para Hoy</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number"><?php echo formatearNumero($estadisticas['turnos_semana'] ?? 0); ?></div>
                    <div class="stat-label">Turnos Esta Semana</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📈</div>
                    <div class="stat-number"><?php echo formatearNumero($estadisticas['turnos_mes'] ?? 0); ?></div>
                    <div class="stat-label">Turnos Este Mes</div>
                </div>
            </div>
        </div>

        <!-- Usuarios por Rol -->
        <div class="chart-container">
            <h3 class="section-title">👥 Distribución de Usuarios por Rol</h3>
            <?php if (!empty($estadisticas['usuarios_por_rol'])): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Rol</th>
                                <th>Cantidad de Usuarios</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($estadisticas['usuarios_por_rol'] as $fila): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fila['nom_rol']); ?></td>
                                    <td><?php echo formatearNumero($fila['total']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <div class="no-data-icon">👥</div>
                    <h3>No se encontraron usuarios</h3>
                    <p>No hay datos de usuarios disponibles para mostrar en este momento</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Turnos por Estado -->
        <div class="chart-container">
            <h3 class="section-title">📋 Estado de los Turnos</h3>
            <?php if (!empty($estadisticas['turnos_por_estado'])): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Estado</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($estadisticas['turnos_por_estado'] as $fila): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fila['estado_tur']); ?></td>
                                    <td><?php echo formatearNumero($fila['total']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <div class="no-data-icon">📋</div>
                    <h3>No se encontraron turnos</h3>
                    <p>No hay turnos programados para mostrar estadísticas</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Turnos por Servicio -->
        <div class="chart-container">
            <h3 class="section-title">🏥 Turnos por Servicio</h3>
            <?php if (!empty($estadisticas['turnos_por_servicio'])): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Servicio</th>
                                <th>Cantidad de Turnos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($estadisticas['turnos_por_servicio'] as $fila): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fila['nom_ser']); ?></td>
                                    <td><?php echo formatearNumero($fila['total']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <div class="no-data-icon">🏥</div>
                    <h3>No se encontraron servicios</h3>
                    <p>No hay servicios con turnos asignados para mostrar</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Información del Sistema -->
        <div class="chart-container">
            <h3 class="section-title">ℹ️ Información del Sistema</h3>
            <div class="system-info-table">
                <table>
                    <tbody>
                        <tr>
                            <th>Fecha de generación del reporte</th>
                            <td><?php echo date('d/m/Y H:i:s'); ?></td>
                        </tr>
                        <tr>
                            <th>Usuario que generó el reporte</th>
                            <td><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></td>
                        </tr>
                        <tr>
                            <th>Base de datos</th>
                            <td><?php echo DB_NAME ?? 'Clinica_Salus'; ?></td>
                        </tr>
                        <tr>
                            <th>Estado del sistema</th>
                            <td><span class="status-operative">✅ Operativo</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Enhanced animations and interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Animate statistics cards with staggered effect
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';

                setTimeout(() => {
                    card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150);

                // Add click animation effect
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

            // Animate chart containers
            const chartContainers = document.querySelectorAll('.chart-container');
            chartContainers.forEach((container, index) => {
                container.style.opacity = '0';
                container.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    container.style.transition = 'all 0.5s ease-out';
                    container.style.opacity = '1';
                    container.style.transform = 'translateY(0)';
                }, 300 + (index * 100));
            });

            // Enhanced table row hover effects
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.2s ease';
                    this.style.transform = 'translateX(5px)';
                    this.style.background = 'rgba(0, 91, 150, 0.08)';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                    this.style.background = '';
                });
            });

            // Add dynamic number formatting animation (optional enhancement)
            const statNumbers = document.querySelectorAll('.stat-number');
            statNumbers.forEach(number => {
                const finalValue = parseInt(number.textContent.replace(/[,.]/g, ''));
                if (finalValue > 0) {
                    animateCounter(number, 0, finalValue, 1000);
                }
            });
        });

        // Counter animation function
        function animateCounter(element, start, end, duration) {
            const startTime = performance.now();
            const formatted = element.textContent.includes(',');

            const animate = (currentTime) => {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);

                const currentValue = Math.floor(start + (end - start) * progress);

                if (formatted) {
                    element.textContent = currentValue.toLocaleString('es-CO');
                } else {
                    element.textContent = currentValue;
                }

                if (progress < 1) {
                    requestAnimationFrame(animate);
                }
            };

            requestAnimationFrame(animate);
        }

        // Print functionality enhancement
        function prepareForPrint() {
            const printButton = document.createElement('button');
            printButton.textContent = '🖨️ Imprimir Reporte';
            printButton.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: var(--color-primary);
                color: white;
                border: none;
                padding: 12px 20px;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                z-index: 1000;
            `;
            printButton.onclick = () => window.print();
            document.body.appendChild(printButton);
        }

        // Initialize print functionality
        prepareForPrint();
    </script>
</body>
</html>
