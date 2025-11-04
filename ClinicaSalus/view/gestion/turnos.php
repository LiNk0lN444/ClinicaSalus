<?php
// Vista: app/view/turnos.php

session_start();

// --- Requerimientos del Modelo/Controlador ---
require_once "../../model/gestion.turnos.php";
require_once "../../model/gestion.servicios.php";
require_once "../../model/gestion.usuarios.php"; // Para obtener la lista de usuarios (pacientes)
// Removed require for non-existent funcion.php

// --- 1. Saneamiento de Entradas (Filtros y Búsqueda) ---
$busqueda = isset($_GET['busqueda']) ? htmlspecialchars(trim($_GET['busqueda'])) : null;
$filtro_servicio = $_GET['filtro_servicio'] ?? null;
$filtro_usuario = $_GET['filtro_usuario'] ?? null;
$filtro_fecha = $_GET['filtro_fecha'] ?? null;
$filtro_medico = $_GET['filtro_medico'] ?? null;

// Asegurar que los filtros no vacíos se saniten
if ($filtro_servicio !== null && $filtro_servicio !== '') {
    $filtro_servicio = htmlspecialchars(trim($filtro_servicio));
} else {
    $filtro_servicio = null;
}
if ($filtro_usuario !== null && $filtro_usuario !== '') {
    $filtro_usuario = htmlspecialchars(trim($filtro_usuario));
} else {
    $filtro_usuario = null;
}
if ($filtro_fecha !== null && $filtro_fecha !== '') {
    $filtro_fecha = htmlspecialchars(trim($filtro_fecha));
} else {
    $filtro_fecha = null;
}
if ($filtro_medico !== null && $filtro_medico !== '') {
    $filtro_medico = htmlspecialchars(trim($filtro_medico));
} else {
    $filtro_medico = null;
}


// --- 2. Obtención de Datos ---
try {
    $turnos = Turno::listar($busqueda, $filtro_servicio, $filtro_usuario, $filtro_fecha, $filtro_medico);
    $servicios_disponibles = Servicio::listar(); // Para el select de servicios
    $usuarios_disponibles = Usuario::listar(); // Para el select de usuarios (pacientes y otros)
    $medicos_disponibles = Turno::listarMedicos(); // Para el select de médicos (asume que esta función existe)
} catch (Exception $e) {
    // Manejo de error de base de datos
    $db_error = "Error al cargar datos: " . $e->getMessage();
    $turnos = [];
    $servicios_disponibles = [];
    $usuarios_disponibles = [];
    $medicos_disponibles = [];
}

// --- 3. Preparar Edición ---
$turno_a_editar = null;
$mostrar_editar = false;
$id_editar = $_GET['editar'] ?? null;

if ($id_editar !== null && is_string($id_editar)) {
    $id_editar_sanitized = htmlspecialchars(trim($id_editar));
    try {
        $turno_a_editar = Turno::obtenerPorId($id_editar_sanitized);

        if (!$turno_a_editar) {
            $db_error = "Turno no encontrado para editar.";
        } else {
            $mostrar_editar = true;
        }
    } catch (Exception $e) {
        $db_error = "Error al obtener el turno para editar: " . $e->getMessage();
    }
}

// --- 4. Función de Mensajes (Saneada) ---
function mostrar_mensaje_seguro(string $tipo) {
    if (isset($_GET[$tipo])) {
        $mensaje = htmlspecialchars($_GET[$tipo]);
        $style = ($tipo === 'mensaje') ? 'color: green;' : 'color: red;';
        echo "<p style='{$style} text-align: center; font-weight: bold;'>".$mensaje."</p>";
    }
}

// ----------------------------------------------------
// Inicio del HTML
// ----------------------------------------------------
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Turnos</title>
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

        header nav h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--color-primary);
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInScale 0.8s ease-out 0.2s both;
        }

        header nav img {
            height: 50px;
            width: auto;
            transition: var(--transition);
            animation: fadeInScale 0.8s ease-out;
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

        .contenedor-gestion {
            max-width: 1400px;
            margin: 0 auto;
            padding: 120px 2rem 4rem;
            display: grid;
            gap: 3rem;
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
        }

        .section-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--color-primary);
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .form-group {
            position: relative;
            animation: fadeInUp 1s ease-out;
        }

        .form-group:nth-child(odd) {
            animation-delay: 0.1s;
        }

        .form-control {
            width: 100%;
            padding: 1.25rem 1.25rem 1.25rem 3.5rem;
            border: 2px solid var(--color-gray-300);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background: var(--color-white);
            box-sizing: border-box;
            animation: pulse 2s infinite;
            color: var(--color-text);
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(0, 91, 150, 0.1);
            animation: none;
        }

        .form-control:hover, .form-select:hover {
            border-color: var(--color-gray-400);
        }

        .form-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-gray-500);
            transition: var(--transition);
            z-index: 1;
        }

        .form-control:focus + .form-icon {
            color: var(--color-primary);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.5em;
            padding-right: 3rem;
            cursor: pointer;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1.25rem 2.5rem;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            background: var(--gradient-primary);
            color: var(--color-white);
            box-shadow: var(--shadow-md);
            margin-top: 1.5rem;
        }

        .btn-primary::before {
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

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        .btn-secondary {
            background: var(--color-gray-600);
            color: var(--color-white);
        }

        .btn-secondary:hover {
            background: var(--color-gray-700);
        }

        .edit-form {
            border: 2px solid var(--color-primary);
            background: var(--color-white);
            padding: 2rem;
            margin-top: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            animation: fadeInUp 1s ease-out;
        }

        .edit-form form {
            margin: 0;
        }

        .edit-form button {
            background: var(--gradient-primary);
            margin-right: 1rem;
        }

        .edit-form button[style*='background-color: #555'] {
            background: var(--color-gray-600);
        }

        .edit-form button[style*='background-color: #555']:hover {
            background: var(--color-gray-700);
        }

        .search-filter-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            margin-bottom: 2rem;
            align-items: start;
            padding: 2rem;
            background: var(--color-white);
            border-radius: var(--border-radius);
            border: 1px solid var(--color-gray-200);
            box-shadow: var(--shadow-sm);
            width: 100%;
            animation: fadeInUp 1s ease-out;
        }

        .search-form, .filter-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .search-form input {
            padding: 1rem;
            border: 2px solid var(--color-gray-300);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .search-form input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(0, 91, 150, 0.1);
        }

        .search-form button, .filter-form button {
            padding: 1rem;
            background: var(--gradient-primary);
            color: var(--color-white);
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }

        .search-form button:hover, .filter-form button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .filter-form label {
            color: var(--color-primary);
            font-weight: 600;
        }

        .filter-form input[type="date"], .filter-form select {
            padding: 0.875rem;
            border: 2px solid var(--color-gray-300);
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            transition: var(--transition);
            background: var(--color-white);
            color: var(--color-text);
        }

        .filter-form input[type="date"]:focus, .filter-form select:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(0, 91, 150, 0.1);
        }

        .filter-clear-btn {
            background: var(--color-danger) !important;
        }

        .filter-clear-btn:hover {
            background: #c82333 !important;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--color-text-light);
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--color-text);
        }

        .table-container {
            background: var(--color-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: fadeInUp 1s ease-out;
        }

        .tabla-turnos {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-turnos thead th {
            background: var(--gradient-primary);
            color: var(--color-white);
            padding: 1.25rem 1rem;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }

        .tabla-turnos tbody td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid var(--color-gray-200);
            vertical-align: middle;
            color: var(--color-text);
        }

        .turno-row {
            transition: var(--transition);
            cursor: pointer;
        }

        .turno-row:hover {
            background: var(--color-light);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        .turno-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .turno-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .turno-details {
            flex: 1;
        }

        .turno-name {
            font-weight: 600;
            color: var(--color-text);
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
        }

        .turno-code {
            font-size: 0.8rem;
            color: var(--color-text-light);
        }

        .service-badge, .medico-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .service-badge {
            background: rgba(0, 123, 255, 0.1);
            color: var(--color-primary);
        }

        .medico-badge {
            background: rgba(40, 167, 69, 0.1);
            color: var(--color-success);
        }

        .medico-na {
            background: rgba(108, 117, 125, 0.1);
            color: var(--color-gray-600);
        }

        .date-time-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .date-info, .time-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--color-text-light);
        }

        .date-info i, .time-info i {
            color: var(--color-primary);
            width: 16px;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .btn-icon {
            min-width: 100px;
            height: 40px;
            padding: 0 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }

        .btn-edit {
            background: var(--color-warning);
            color: var(--color-white);
        }

        .btn-edit:hover {
            background: #e0a800;
            transform: scale(1.1);
            box-shadow: var(--shadow-md);
        }

        .btn-delete {
            background: var(--color-danger);
            color: var(--color-white);
        }

        .btn-delete:hover {
            background: #c82333;
            transform: scale(1.1);
            box-shadow: var(--shadow-md);
        }

        /* Status Badge */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
            display: inline-block;
        }

        .status-completed {
            background: rgba(40, 167, 69, 0.1);
            color: var(--color-success);
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.1);
            color: var(--color-danger);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .contenedor-gestion {
                padding: 90px 0.75rem 2rem;
                gap: 1.5rem;
            }

            .page-section {
                padding: 1.5rem;
            }

            .section-header h2 {
                font-size: 1.8rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .form-control {
                padding: 1rem 1rem 1rem 3rem;
                font-size: 0.95rem;
            }

            .form-icon {
                left: 1rem;
            }

            .form-select {
                background-size: 1.2em;
                padding-right: 2.5rem;
            }

            .btn-primary {
                padding: 1rem 2rem;
                font-size: 1rem;
            }

            .search-filter-container {
                grid-template-columns: 1fr;
                padding: 1.5rem;
                gap: 1.5rem;
            }

            .filter-form {
                gap: 0.75rem;
            }

            .filter-form label {
                font-size: 0.9rem;
            }

            .filter-form select, .filter-form input[type="date"] {
                padding: 0.75rem;
                font-size: 0.9rem;
            }

            table {
                font-size: 0.8rem;
            }

            .tabla-turnos thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.75rem;
            }

            .tabla-turnos tbody td {
                padding: 0.75rem 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }

            .btn-icon {
                width: 100%;
                min-width: unset;
                padding: 0.5rem;
                font-size: 0.8rem;
            }

            .turno-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .turno-avatar {
                width: 35px;
                height: 35px;
                font-size: 0.7rem;
            }

            header nav h1 {
                font-size: 1.4rem;
            }

            header nav img {
                width: 100px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .contenedor-gestion {
                padding: 100px 1rem 3rem;
                gap: 2rem;
            }

            .form-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }

            .search-filter-container {
                grid-template-columns: 1fr;
                padding: 2rem;
                gap: 1.5rem;
            }

            .tabla-turnos thead th {
                padding: 0.875rem 0.75rem;
            }

            .tabla-turnos tbody td {
                padding: 0.875rem 0.75rem;
            }

            .actions {
                gap: 0.75rem;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .contenedor-gestion {
                gap: 2.5rem;
            }

            .form-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }

            .search-filter-container {
                grid-template-columns: 1fr 1fr;
                gap: 2.5rem;
            }

            .filter-form select, .filter-form input[type="date"] {
                font-size: 0.9rem;
            }
        }

        @media (min-width: 1025px) and (max-width: 1440px) {
            .form-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 2rem;
            }

            .search-filter-container {
                grid-template-columns: 1fr 2.5fr;
                gap: 2rem;
            }
        }

        @media (min-width: 1441px) {
            .contenedor-gestion {
                padding: 130px 2rem 4rem;
            }

            .form-grid {
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                gap: 2.5rem;
            }

            .search-filter-container {
                grid-template-columns: 1fr 3fr;
                gap: 3rem;
            }

            .filter-form {
                gap: 1.25rem;
            }
        }

        /* Print Styles */
        @media print {
            header, .search-filter-container, .actions {
                display: none !important;
            }

            .page-section {
                box-shadow: none;
                border: 1px solid #ddd;
                page-break-inside: avoid;
            }

            body {
                background: white !important;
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

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 91, 150, 0.4);
            }
            50% {
                box-shadow: 0 0 0 0 rgba(0, 91, 150, 0.4);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 91, 150, 0);
            }
        }

        /* Additional filter styles */
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
        }

        /* Hidden form */
        .hidden {
            display: none;
        }

        /* Hover effects */
        .edit-form, .search-filter-container {
            position: relative;
            overflow: hidden;
        }

        .edit-form::before, .search-filter-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .edit-form:hover::before, .search-filter-container:hover::before {
            transform: scaleX(1);
        }
    </style>
</head>
<body>

<header>
    <nav class="hi">
        <img src="../img/clinica_salus.png" style="width: 120px;" alt="Logo Vitalis">
        <h1>Gestión de Turnos</h1>
        <a href="../menus/menu_admin.php" title="Volver al Menú">⬅</a>
    </nav>
</header>

<div class="contenedor-gestion">
    <?php 
    mostrar_mensaje_seguro('mensaje');
    mostrar_mensaje_seguro('error');
    if (isset($db_error)) {
        echo "<p style='color: red; text-align: center; font-weight: bold;'>".$db_error."</p>";
    }
    ?>

    <h2>Programar Nuevo Turno</h2>
    <form method="POST" action="../../controller/gestion_turnos.controller.php">
        <input type="hidden" name="accion" value="agregar">

        <select id="cod_ser" name="cod_ser" required>
            <option value="">Seleccione un Servicio</option>
            <?php foreach ($servicios_disponibles as $servicio): ?>
                <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>">
                    <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="cod_usu" name="cod_usu" required>
            <option value="">Seleccione un Usuario (Paciente)</option>
            <?php foreach ($usuarios_disponibles as $usuario): ?>
                <option value="<?php echo htmlspecialchars($usuario['cod_usu']); ?>">
                    <?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu'] . ' (' . $usuario['numId_usu'] . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="cod_med" name="cod_med">
            <option value="">Sin Médico Asignado</option> 
            <?php foreach ($medicos_disponibles as $medico): ?>
                <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>">
                    <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="date" id="fecha_tur" name="fecha_tur" required>
        <input type="time" id="hora_tur" name="hora_tur" required>
 
        <button type="submit">Programar Turno</button>
    </form>

    <?php if ($mostrar_editar && $turno_a_editar): ?>
    <div class="page-section">
        <div class="section-header">
            <h2>Editar Turno</h2>
            <p>Modifique la información del turno seleccionado</p>
        </div>
        <form id="formEditarTurno" method="POST" action="../../controller/gestion_turnos.controller.php">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="cod_tur" value="<?php echo htmlspecialchars($turno_a_editar['cod_tur']); ?>">
            <div class="form-grid">
                <div class="form-group">
                    <select id="edit_cod_ser" name="cod_ser" required class="form-control">
                        <option value="">Seleccione un Servicio</option>
                        <?php foreach ($servicios_disponibles as $servicio): ?>
                            <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"
                                <?php echo ($turno_a_editar['cod_ser'] == $servicio['cod_ser']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-icon">🏥</span>
                </div>

                <div class="form-group">
                    <select id="edit_cod_usu" name="cod_usu" required class="form-control">
                        <option value="">Seleccione un Usuario (Paciente)</option>
                        <?php foreach ($usuarios_disponibles as $usuario): ?>
                            <option value="<?php echo htmlspecialchars($usuario['cod_usu']); ?>"
                                <?php echo ($turno_a_editar['cod_usu'] == $usuario['cod_usu']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu'] . ' (' . $usuario['numId_usu'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-icon">👤</span>
                </div>

                <div class="form-group">
                    <select id="edit_cod_med" name="cod_med" class="form-control">
                        <option value="">Sin Médico Asignado</option>
                        <?php foreach ($medicos_disponibles as $medico): ?>
                            <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>"
                                <?php
                                // Se usa isset() para verificar si cod_med existe en el arreglo del turno
                                $selected = (isset($turno_a_editar['cod_med']) && $turno_a_editar['cod_med'] == $medico['cod_usu']) ? 'selected' : '';
                                echo $selected;
                                ?>>
                                <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-icon">👨‍⚕️</span>
                </div>

                <div class="form-group">
                    <input type="date" id="edit_fecha_tur" name="fecha_tur" required class="form-control"
                           value="<?php echo htmlspecialchars($turno_a_editar['fecha_tur']); ?>">
                    <span class="form-icon">📅</span>
                </div>

                <div class="form-group">
                    <input type="time" id="edit_hora_tur" name="hora_tur" required class="form-control"
                           value="<?php echo htmlspecialchars($turno_a_editar['hora_tur']); ?>">
                    <span class="form-icon">🕐</span>
                </div>
            </div>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Cambios
                </button>
                <button type="button" onclick="window.location.href='turnos.php'" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="search-filter-container">
        <form method="GET" action="turnos.php" class="search-form">
            <input type="text" name="busqueda" placeholder="Buscar por código de turno, usuario o servicio" 
                   value="<?php echo htmlspecialchars($busqueda ?? ''); ?>">
            <button type="submit">Buscar</button>
        </form>

        <form method="GET" action="turnos.php" class="filter-form">
            <?php if ($busqueda): ?>
                 <input type="hidden" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>">
            <?php endif; ?>

            <label for="filter_servicio">Filtrar por Servicio:</label>
            <select id="filter_servicio" name="filtro_servicio">
                <option value="">Todos los Servicios</option>
                <?php foreach ($servicios_disponibles as $servicio): ?>
                    <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"
                        <?php echo ($filtro_servicio == $servicio['cod_ser']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="filter_usuario">Filtrar por Usuario (Paciente):</label>
            <select id="filter_usuario" name="filtro_usuario">
                <option value="">Todos los Usuarios</option>
                <?php foreach ($usuarios_disponibles as $usuario): ?>
                    <option value="<?php echo htmlspecialchars($usuario['cod_usu']); ?>"
                        <?php echo ($filtro_usuario == $usuario['cod_usu']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="filter_medico">Filtrar por Médico:</label>
            <select id="filter_medico" name="filtro_medico">
                <option value="">Todos los Médicos</option>
                <?php foreach ($medicos_disponibles as $medico): ?>
                    <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>"
                        <?php echo ($filtro_medico == $medico['cod_usu']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="filter_fecha">Filtrar por Fecha:</label>
            <input type="date" id="filter_fecha" name="filtro_fecha" 
                   value="<?php echo htmlspecialchars($filtro_fecha ?? ''); ?>">

            <button type="submit">Aplicar Filtros</button>
             <?php 
                // Botón para limpiar los filtros si alguno está activo
                if ($filtro_servicio || $filtro_usuario || $filtro_fecha || $filtro_medico) : 
             ?>
                <button type="button" onclick="window.location.href='turnos.php'" style="background-color: #e74c3c; margin-top: 10px;">Limpiar Filtros</button>
            <?php endif; ?>
        </form>
    </div>

    <div class="page-section">
        <div class="section-header">
            <h3>Lista de Turnos (<?php echo count($turnos); ?> encontrados)</h3>
            <p>Administre todos los turnos programados en el sistema</p>
        </div>
        <?php if (!empty($turnos)): ?>
        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Turno</th>
                        <th>Detalles</th>
                        <th>Horario</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($turnos as $turno): ?>
                    <tr class="user-row">
                        <td class="turno-info">
                            <div class="turno-avatar">
                                <?php echo strtoupper(substr($turno['nom_paciente'], 0, 1)); ?>
                            </div>
                            <div class="turno-details">
                                <div class="turno-code"><?php echo htmlspecialchars($turno['cod_tur']); ?></div>
                                <div class="turno-name"><?php echo htmlspecialchars($turno['nom_paciente'] . ' ' . $turno['ape_paciente']); ?></div>
                            </div>
                        </td>
                        <td>
                            <div class="service-badge"><?php echo htmlspecialchars($turno['nom_ser']); ?></div>
                            <div class="medico-badge <?php echo $turno['nom_medico'] ? '' : 'medico-na'; ?>">
                                <?php echo htmlspecialchars($turno['nom_medico'] ? $turno['nom_medico'] . ' ' . $turno['ape_medico'] : 'Sin médico asignado'); ?>
                            </div>
                        </td>
                        <td class="date-time-info">
                            <div class="date-info">
                                <i class="fas fa-calendar"></i> <?php echo htmlspecialchars($turno['fecha_tur']); ?>
                            </div>
                            <div class="time-info">
                                <i class="fas fa-clock"></i> <?php echo htmlspecialchars($turno['hora_tur']); ?>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-completed">Programado</span>
                        </td>
                        <td class="action-buttons">
                            <button type="button" onclick="location.href='turnos.php?editar=<?php echo htmlspecialchars($turno['cod_tur']); ?>'" class="btn-icon btn-edit" title="Editar turno">
                                <i class="fas fa-edit"></i> Editar
                            </button>
                            <button type="button" onclick="confirmDelete('<?php echo htmlspecialchars($turno['cod_tur']); ?>', '<?php echo htmlspecialchars($turno['nom_paciente'] . ' ' . $turno['ape_paciente']); ?>')" class="btn-icon btn-delete" title="Eliminar turno">
                                <i class="fas fa-trash-alt"></i> Eliminar
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-calendar-times"></i>
            </div>
            <h3>No se encontraron turnos</h3>
            <p>Intente ajustar su búsqueda o filtros para encontrar resultados</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmDelete(turnoId, pacienteName) {
    const result = confirm(`¿Estás seguro de que deseas eliminar el turno para el paciente "${pacienteName}"?\n\nEsta acción no se puede deshacer.`);

    if (result) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../../controller/gestion_turnos.controller.php';

        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'accion';
        actionInput.value = 'eliminar';

        const turnoInput = document.createElement('input');
        turnoInput.type = 'hidden';
        turnoInput.name = 'cod_tur';
        turnoInput.value = turnoId;

        form.appendChild(actionInput);
        form.appendChild(turnoInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Add tooltips and hover effects
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to table rows
    const rows = document.querySelectorAll('.user-row');
    rows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        setTimeout(() => {
            row.style.transition = 'all 0.5s ease-out';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, index * 50);
    });
});
</script>
</body>
</html>
