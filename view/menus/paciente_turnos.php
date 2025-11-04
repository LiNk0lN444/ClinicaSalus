<?php
session_start();

// Validar que el usuario esté logueado y obtener su ID.
if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
}
$cod_usu_paciente = $_SESSION['cod_usu'];
// Usar Clínica Salus para consistencia, asumiendo que ese es el nombre correcto.
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Paciente';

require_once "../../model/turno.php";
require_once "../../model/gestion.servicios.php";
// Removed require for non-existent funcion.php

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;
$filtro_servicio = isset($_GET['filtro_servicio']) && $_GET['filtro_servicio'] != '' ? $_GET['filtro_servicio'] : null;
$filtro_fecha = isset($_GET['filtro_fecha']) && $_GET['filtro_fecha'] != '' ? $_GET['filtro_fecha'] : null;

// Listar solo los turnos del paciente logueado
$turnos = Turno::listar($busqueda, $filtro_servicio, $cod_usu_paciente, $filtro_fecha);
$servicios_disponibles = Servicio::listar();
$medicos_disponibles = Turno::listarMedicos();

$turno_a_editar = null;
$mostrar_editar = false;

if (isset($_GET['editar']) && is_string($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $turno_a_editar = Turno::obtenerPorId($id_editar);

    if ($turno_a_editar && $turno_a_editar['cod_usu'] == $cod_usu_paciente) {
        $mostrar_editar = true;
    } else {
        // Redirigir si no tiene permiso, para limpiar la URL
        header("Location: paciente_turnos.php?error=No_tienes_permiso_para_editar_este_turno.");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Turnos - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos Generales y Sticky Footer */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            transition: all 0.3s ease;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInFromTop {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(-45deg, #e0f2ff, #b3d9ff, #87ceeb, #add8e6);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            position: relative;
            overflow-x: hidden;
            color: #003f6b;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("../img/clinica_salus.2.jpg");
            background-size: cover;
            background-position: center;
            opacity: 0.1;
            z-index: -1;
        }
        
        /* Contenido Principal para Sticky Footer */
        .main-content {
            flex-grow: 1;
        }

        /* Cabecera y Navegación */
        header {
            background: linear-gradient(135deg, #005b96, #007bff);
            color: white;
            padding: 40px 40px;
            position: relative;
            min-height: 140px;
            display: flex;
            align-items: center;
            animation: slideInFromTop 1s ease-out;
            overflow: hidden;
        }

        header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                rgba(255,255,255,0.1),
                rgba(255,255,255,0.1) 10px,
                transparent 10px,
                transparent 20px
            );
            animation: slideInFromTop 2s ease-out;
        }

        header > * {
            position: relative;
            z-index: 1;
        }

        .logo-img {
            position: absolute;
            top: 20px;
            left: 20px;
            height: 80px;
            transition: transform 0.3s ease;
            animation: fadeInUp 1s ease-out;
        }

        .logo-img:hover {
            transform: scale(1.1);
        }

        .header-text h1 {
            background: linear-gradient(45deg, #ffffff, #e0f2ff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
        }

        .header-text p {
            margin: 10px 0 0;
            font-size: 18px;
        }

        nav {
            background: linear-gradient(135deg, #003f6b, #005b96);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            flex-wrap: wrap;
            animation: slideInFromTop 1.2s ease-out;
            position: relative;
            z-index: 1000;
        }

        /* Hamburger Menu Button */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .hamburger:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .hamburger .bar {
            width: 25px;
            height: 3px;
            background-color: white;
            margin: 3px 0;
            transition: 0.4s;
            border-radius: 2px;
        }

        .hamburger.active .bar:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .hamburger.active .bar:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active .bar:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        nav a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            border-radius: 5px;
            position: relative;
            overflow: hidden;
        }

        nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        nav a:hover::before {
            left: 100%;
        }

        nav a:hover {
            background-color: #004f84;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        nav a.active {
            background-color: #0099cc;
            font-weight: bold;
        }

        .nav-left, .nav-right {
            display: flex;
            align-items: center;
        }

        .nav-right h1 {
            color: #f4f4f4;
            margin: 0;
            font-size: 1.1rem;
            padding: 0 10px;
            animation: fadeInUp 1.5s ease-out;
        }

        /* Menu Links Container for Animations */
        .nav-links {
            display: flex;
            gap: 0;
            align-items: center;
        }

        .nav-links.mobile-hidden {
            display: none;
        }

        /* Contenedor Principal */
        .contenedor-gestion {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            color: #003f6b;
            animation: scaleIn 1s ease-out;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
        }

        h2 {
            border-bottom: 2px solid #e0f2ff;
            padding-bottom: 10px;
            margin-bottom: 25px;
            color: #005b96;
            text-align: center;
            font-size: 2em;
        }

        h3 {
            margin-top: 30px;
            margin-bottom: 15px;
            color: #003f6b;
            font-size: 1.5em;
            animation: fadeInUp 1s ease-out;
        }


        /* --- Formulario de Solicitud/Edición --- */
        .formulario-solicitud, .edit-form {
            background: linear-gradient(135deg, #f9f9f9, #e6f0fa);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            animation: fadeInUp 1s ease-out;
            transition: transform 0.3s ease;
        }

        .formulario-solicitud:hover, .edit-form:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        .feedback-message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .feedback-message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }


        /* --- Formulario de Solicitud/Edición --- */
        .formulario-solicitud, .edit-form {
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px 30px;
            align-items: center;
        }

        .campo-formulario {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .campo-formulario label, .edit-form label {
            flex-basis: 30%;
            text-align: right;
            font-weight: bold;
            color: #005b96;
            min-width: 80px; /* Ancho mínimo para etiquetas */
        }
        
        .campo-formulario input,
        .campo-formulario select,
        .edit-form input,
        .edit-form select {
            flex-grow: 1;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            color: #333;
            background-color: white;
            min-width: 0;
        }

        .form-actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 10px;
        }
        
        .formulario-solicitud button, .edit-form button {
            background-color: #0099cc;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
            width: auto;
        }

        .formulario-solicitud button:hover, .edit-form button:hover {
            background-color: #007299;
        }

        .edit-form .btn-cancelar {
            background-color: #6c757d;
        }
        .edit-form .btn-cancelar:hover {
            background-color: #5a6268;
        }

        /* --- Búsqueda y Filtros --- */
        .search-filter-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .search-form, .filter-form {
            padding: 15px;
            background-color: #f0f8ff;
            border-radius: 8px;
            border: 1px solid #cceeff;
            flex-grow: 1;
            min-width: 300px;
            display: flex;
            flex-direction: column;
        }
        
        .filter-form label {
            margin-top: 10px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .search-form input, .filter-form select, .filter-form input[type="date"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .search-form button, .filter-form button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
            transition: background-color 0.3s;
        }

        .search-form button:hover, .filter-form button:hover {
            background-color: #0056b3;
        }

        /* --- Tabla de Turnos --- */
        .table-responsive {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            min-width: 700px; /* Asegura que la tabla no se colapse demasiado */
            border-collapse: collapse;
            background-color: #e6f0fa;
        }

        table tr {
            transition: background-color 0.3s ease;
        }

        table tr:hover {
            background-color: #cceeff;
            animation: pulse 1s ease-in-out;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #cceeff;
        }

        table th {
            background-color: #005b96;
            color: white;
            text-transform: uppercase;
            font-size: 0.9em;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .acciones a, .acciones button {
            padding: 8px 10px;
            border-radius: 5px;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1em;
            width: 35px;
            height: 35px;
        }

        .btn-edit { background-color: #f39c12; }
        .btn-delete { background-color: #e74c3c; }

        .btn-edit:hover { background-color: #d68910; }
        .btn-delete:hover { background-color: #c0392b; }
        
        .acciones form {
             margin: 0;
             display: inline;
        }

        /* Pie de página */
        footer {
            background-color: #003f6b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 0; /* Ya está manejado por body flex */
        }
        
        /* Additional Responsive Breakpoints */
        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .search-filter-container {
                flex-direction: column;
                gap: 15px;
            }
            .search-form, .filter-form {
                min-width: auto;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                min-height: auto;
                padding: 20px;
            }
            .logo-img {
                position: static;
                height: 60px;
                margin-bottom: 15px;
            }
            .header-text h1 {
                font-size: 1.8rem;
            }
            .header-text p {
                font-size: 16px;
            }
            nav {
                position: static;
                padding: 10px;
                border-radius: 15px;
                margin: 20px auto;
                max-width: 100%;
                flex-direction: row;
                justify-content: center;
            }
            .hamburger {
                display: flex;
            }
            .nav-links {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: linear-gradient(135deg, #003f6b, #005b96);
                flex-direction: column;
                width: 100%;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.5s ease-in-out, padding 0.5s ease;
                z-index: 999;
                border-radius: 0 0 15px 15px;
            }
            .nav-links.active {
                max-height: 300px;
                padding: 20px 0;
            }
            .nav-left, .nav-right {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }
            nav a {
                justify-content: center;
                padding: 15px 20px;
                border-radius: 8px;
                margin: 5px 10px;
            }
            .nav-right h1 {
                text-align: center;
                padding: 0;
                margin-bottom: 10px;
                font-size: 1em;
            }
            .contenedor-gestion {
                margin: 20px 15px;
                padding: 20px;
                border-radius: 15px;
            }
            .formulario-solicitud, .edit-form {
                padding: 20px;
                border-radius: 12px;
            }
            .campo-formulario {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .campo-formulario label {
                text-align: left;
                flex-basis: auto;
                font-size: 1.1em;
            }
            .campo-formulario input,
            .campo-formulario select,
            .edit-form input,
            .edit-form select {
                width: 100%;
            }
            .form-actions {
                flex-direction: column;
                gap: 12px;
            }
            .formulario-solicitud button, .edit-form button {
                width: 100%;
                padding: 14px;
            }
            table {
                min-width: 600px;
                font-size: 0.9em;
            }
            h2 {
                font-size: 1.8rem;
            }
            h3 {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 15px;
            }
            .contenedor-gestion {
                margin: 10px 10px;
                padding: 15px;
            }
            .formulario-solicitud, .edit-form {
                padding: 15px;
            }
            .search-form, .filter-form {
                padding: 12px;
            }
            table {
                min-width: 500px;
            }
            table th, table td {
                padding: 8px 6px;
                font-size: 0.85em;
            }
            .acciones a, .acciones button {
                width: 30px;
                height: 30px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>

    <header>
        <img src="../img/clinica_salus.png" class="logo-img" alt="Logo Clínica Salus">
        <div class="header-text">
            <h1>Clínica Salus</h1>
            <p>Cuidando tu salud con excelencia y compromiso</p>
        </div>
    </header>

    <nav>
        <div class="hamburger" id="hamburger-menu">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
        <div class="nav-links" id="nav-links">
            <div class="nav-left">
                <a href="../menu_paciente.php">Inicio</a>
                <a href="nosotros.html">Nosotros</a>
                <a href="paciente_servicios.php">Servicios</a>
                <a href="paciente_turnos.php" class="active">Mis Turnos</a>
                <a href="contato.html">Contacto</a>
            </div>
            <div class="nav-right">
                <h1>Bienvenido, <?php echo htmlspecialchars($usuario_nombre); ?></h1>
            </div>
        </div>
    </nav>
    
    <div class="main-content">
        <div class="contenedor-gestion">
            
            <?php
            // Mostrar mensajes de feedback al inicio del contenedor
            if (isset($_GET['mensaje'])): ?>
                <p class="feedback-message success"><?php echo htmlspecialchars(str_replace('_', ' ', $_GET['mensaje'])); ?></p>
            <?php endif;
            if (isset($_GET['error'])): ?>
                <p class="feedback-message error"><?php echo htmlspecialchars(str_replace('_', ' ', $_GET['error'])); ?></p>
            <?php endif; ?>

            <!-- Debug Information (only show if there are errors) -->
            <?php if (isset($_GET['error']) || isset($_GET['debug'])): ?>
                <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #ffc107;">
                    <h4>🔧 Debug Information:</h4>
                    <p><strong>User ID:</strong> <?php echo htmlspecialchars($cod_usu_paciente); ?></p>
                    <p><strong>Session Name:</strong> <?php echo htmlspecialchars($usuario_nombre); ?></p>
                    <p><strong>Available Services:</strong> <?php echo count($servicios_disponibles); ?></p>
                    <p><strong>Available Doctors:</strong> <?php echo count($medicos_disponibles); ?></p>
                    <p><strong>Existing Appointments:</strong> <?php echo count($turnos); ?></p>
                    <?php if (isset($_GET['error'])): ?>
                        <p><strong>Error Details:</strong> <?php echo htmlspecialchars($_GET['error']); ?></p>
                    <?php endif; ?>
                    <p><a href="paciente_turnos.php?debug=1" style="color: #007bff;">🔄 Refresh Debug Info</a></p>
                </div>
            <?php endif; ?>

            <!-- Debug Link (only show if no errors) -->
            <?php if (!isset($_GET['error']) && !isset($_GET['debug'])): ?>
                <div style="text-align: center; margin: 10px 0;">
                    <a href="paciente_turnos.php?debug=1" style="color: #6c757d; font-size: 0.9em; text-decoration: none;">🔧 Show Debug Info</a>
                </div>
            <?php endif; ?>

            <?php if ($mostrar_editar): ?>
            <h2>Editar Mi Turno Programado</h2>
            <form id="formEditarTurno" class="edit-form" method="POST" action="../../controller/paciente_controller_turnos.php">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="cod_tur" value="<?php echo htmlspecialchars($turno_a_editar['cod_tur']); ?>">
                <input type="hidden" name="cod_usu" value="<?php echo htmlspecialchars($cod_usu_paciente); ?>">
                
                <div class="form-grid">
                    <label for="edit_cod_ser">Servicio:</label>
                    <select id="edit_cod_ser" name="cod_ser" required>
                        <option value="">Seleccione un Servicio</option>
                        <?php foreach ($servicios_disponibles as $servicio): ?>
                            <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"
                                <?php echo ($turno_a_editar['cod_ser'] == $servicio['cod_ser']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="edit_cod_med">Médico:</label>
                    <select id="edit_cod_med" name="cod_med" required>
                        <option value="">Seleccione un Médico</option>
                        <?php foreach ($medicos_disponibles as $medico): ?>
                            <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>"
                                <?php echo ($turno_a_editar['cod_med'] == $medico['cod_usu']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="edit_fecha_tur">Fecha:</label>
                    <input type="date" id="edit_fecha_tur" name="fecha_tur" required value="<?php echo htmlspecialchars($turno_a_editar['fecha_tur']); ?>" min="<?php echo date('Y-m-d'); ?>">

                    <label for="edit_hora_tur">Hora:</label>
                    <input type="time" id="edit_hora_tur" name="hora_tur" required value="<?php echo htmlspecialchars($turno_a_editar['hora_tur']); ?>">

                    <div class="form-actions">
                        <button type="submit">Guardar Cambios</button>
                        <button type="button" onclick="window.location.href='paciente_turnos.php'" class="btn-cancelar">Cancelar</button>
                    </div>
                </div>
            </form>
            <hr style="margin: 40px 0;">
            <?php endif; ?>


            <h2>Solicitar Nuevo Turno</h2>
            <form method="POST" action="../../controller/paciente_controller_turnos.php" class="formulario-solicitud">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="cod_usu" value="<?php echo htmlspecialchars($cod_usu_paciente); ?>">
                
                <div class="form-grid">
                    <div class="campo-formulario">
                        <label for="cod_ser">Servicio:</label>
                        <select id="cod_ser" name="cod_ser" required>
                            <option value="">Seleccione un Servicio</option>
                            <?php foreach ($servicios_disponibles as $servicio): ?>
                                <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"> 
                                    <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo-formulario">
                        <label for="cod_med">Médico:</label>
                        <select id="cod_med" name="cod_med" required>
                            <option value="">Seleccione un Médico</option>
                            <?php foreach ($medicos_disponibles as $medico): ?>
                                <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>">
                                    <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo-formulario">
                        <label for="fecha_tur">Fecha:</label>
                        <input type="date" id="fecha_tur" name="fecha_tur" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="campo-formulario">
                        <label for="hora_tur">Hora:</label>
                        <input type="time" id="hora_tur" name="hora_tur" required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit">Solicitar Turno</button>
                    </div>
                </div>
            </form>

            <hr style="margin: 40px 0;">


            <h3>Buscar y Filtrar Turnos</h3>
            <div class="search-filter-container">
                <form method="GET" action="paciente_turnos.php" class="search-form">
                    <label for="busqueda">Búsqueda Rápida:</label>
                    <input type="text" id="busqueda" name="busqueda" placeholder="Buscar por código de turno o servicio" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
                    <button type="submit">Buscar</button>
                </form>

                <form method="GET" action="paciente_turnos.php" class="filter-form">
                    <label for="filter_servicio">Filtrar por Especialidad:</label>
                    <select id="filter_servicio" name="filtro_servicio">
                        <option value="">-- Todos los Servicios --</option>
                        <?php foreach ($servicios_disponibles as $servicio): ?>
                            <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"
                                <?php echo ($filtro_servicio == $servicio['cod_ser']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="filter_fecha">Filtrar por Fecha Específica:</label>
                    <input type="date" id="filter_fecha" name="filtro_fecha" value="<?php echo isset($_GET['filtro_fecha']) ? htmlspecialchars($_GET['filtro_fecha']) : ''; ?>">

                    <button type="submit">Aplicar Filtros</button>
                </form>
            </div>

            <h3>Mis Turnos Programados</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Código Turno</th>
                            <th>Servicio</th>
                            <th>Médico</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($turnos)): ?>
                            <?php foreach ($turnos as $turno): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($turno['cod_tur']); ?></td>
                                    <td><?php echo htmlspecialchars($turno['nom_ser']); ?></td>
                                    <td><?php echo htmlspecialchars($turno['nom_med'] . ' ' . $turno['ape_med']); ?></td>
                                    <td><?php echo htmlspecialchars($turno['fecha_tur']); ?></td>
                                    <td><?php echo htmlspecialchars($turno['hora_tur']); ?></td>
                                    <td class="acciones">
                                        <a href="paciente_turnos.php?editar=<?php echo htmlspecialchars($turno['cod_tur']); ?>" class="btn-edit" title="Editar Turno">🖍</a>
                                        
                                        <form method="POST" action="../../controller/paciente_controller_turnos.php">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="cod_tur" value="<?php echo htmlspecialchars($turno['cod_tur']); ?>">
                                            <button type="submit" class="btn-delete" title="Eliminar Turno" onclick="return confirm('¿Estás seguro de que deseas cancelar este turno? Esta acción no se puede deshacer.')">✖</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No se encontraron turnos programados con los filtros aplicados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Message Display Area -->
    <div id="message-container" style="position: fixed; top: 100px; right: 20px; z-index: 9999; max-width: 300px;"></div>

    <footer>
        <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
    </footer>

    <script>
        // Hamburger Menu Toggle Functionality
        const hamburger = document.getElementById('hamburger-menu');
        const navLinks = document.getElementById('nav-links');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        // Close menu when clicking on a link (for better UX)
        navLinks.addEventListener('click', (e) => {
            if (e.target.tagName === 'A') {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            }
        });

        // Close menu when clicking outside (optional)
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            }
        });

        // Function to show messages
        function showMessage(message, type = 'success') {
            const container = document.getElementById('message-container');
            const messageDiv = document.createElement('div');

            messageDiv.className = `message-popup ${type}`;
            messageDiv.innerHTML = `
                <div style="
                    padding: 15px 20px;
                    margin-bottom: 10px;
                    border-radius: 10px;
                    color: white;
                    font-weight: bold;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                    animation: slideInFromRight 0.5s ease-out;
                    ${type === 'success' ? 'background: linear-gradient(135deg, #28a745, #20c997);' : 'background: linear-gradient(135deg, #dc3545, #fd7e14);'}
                ">
                    ${message}
                    <button onclick="this.parentElement.parentElement.remove()" style="
                        float: right;
                        background: none;
                        border: none;
                        color: white;
                        font-size: 20px;
                        cursor: pointer;
                        margin-left: 10px;
                    ">×</button>
                </div>
            `;

            container.appendChild(messageDiv);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (messageDiv.parentElement) {
                    messageDiv.remove();
                }
            }, 5000);
        }

        // Add slideInFromRight animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInFromRight {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            .message-popup {
                position: relative;
            }
        `;
        document.head.appendChild(style);

        // Handle form submission with AJAX
        document.addEventListener('DOMContentLoaded', function() {
            // Handle appointment request forms
            const requestForms = document.querySelectorAll('.formulario-solicitud');

            requestForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);

                    fetch('../../controller/paciente_controller_turnos.php', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showMessage('Su cita fue agendada', 'success');
                            // Reset form
                            this.reset();
                            // Reload page after 2 seconds to show new appointment
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            showMessage('No se pudo agendar', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showMessage('Error al procesar la solicitud', 'error');
                    });
                });
            });

            // Handle delete appointment forms
            const deleteForms = document.querySelectorAll('form[action*="paciente_controller_turnos.php"]');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    // Check if it's a delete form by looking for the hidden input
                    if (!this.querySelector('input[name="accion"][value="eliminar"]')) {
                        return; // Not a delete form, let it proceed normally
                    }

                    // Show confirmation dialog
                    if (!confirm('¿Estás seguro de que deseas cancelar este turno? Esta acción no se puede deshacer.')) {
                        return; // User cancelled
                    }

                    const formData = new FormData(this);

                    fetch('../../controller/paciente_controller_turnos.php', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showMessage('Su cita fue eliminada', 'success');
                            // Reload page after 2 seconds to update the list
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            showMessage('No se pudo eliminar la cita', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showMessage('Error al procesar la solicitud', 'error');
                    });
                });
            });

            // Remove onclick from delete buttons since we handle it via JS
            const deleteButtons = document.querySelectorAll('button[onclick*="confirm"]');
            deleteButtons.forEach(button => {
                button.removeAttribute('onclick');
            });
        });
    </script>

</body>
</html>
