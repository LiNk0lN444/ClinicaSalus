<?php
// Vista: app/view/servicios.php

// Iniciar sesión siempre es el primer paso
session_start();

// Rutas Relativas Robustas. Asume que esta vista está en app/view/
// ⚠️ NOTA: Asegúrate de que estas rutas son correctas en tu entorno.
require_once "../../model/gestion.servicios.php"; 
// Removed require for non-existent funcion.php

// --- Lógica de Procesamiento PHP ---

// Inicialización de variables
$busqueda = null;
$servicios = [];
$error_db = null;
$servicio_a_editar = null;
$mostrar_editar = false;
$id_editar = $_GET['editar'] ?? null; // Null Coalescing Operator (PHP 7+)

// 1. Saneamiento de la entrada de búsqueda
if (isset($_GET['busqueda'])) {
    $busqueda = htmlspecialchars(trim($_GET['busqueda']));
}

// 2. Obtener la lista de servicios con manejo de excepciones
try {
    // Asumiendo que la clase Servicio y el método listar están definidos
    // La función trim() asegura que el modelo no reciba espacios inútiles
    $servicios = Servicio::listar($busqueda); 
} catch (Exception $e) {
    // Usa error_log para registrar el error real, y da un mensaje genérico al usuario
    error_log("Error al cargar servicios: " . $e->getMessage());
    $error_db = "Error al cargar los servicios. Por favor, inténtelo de nuevo.";
}


// 3. Verificación y Obtención de Servicio para Edición con manejo de errores
if ($id_editar !== null && is_numeric($id_editar)) {
    $id_editar_int = (int)$id_editar;
    try {
        $servicio_a_editar = Servicio::obtenerPorId($id_editar_int);

        if (!$servicio_a_editar) {
            $error_db = "Servicio no encontrado para editar (ID: " . htmlspecialchars($id_editar) . ").";
        } else {
            $mostrar_editar = true;
        }
    } catch (Exception $e) {
        error_log("Error al obtener servicio para editar: " . $e->getMessage());
        $error_db = "Error al intentar editar el servicio. Por favor, inténtelo de nuevo.";
    }
}

// 4. Función para mostrar mensajes de estado de forma limpia y segura (XSS)
function mostrar_mensaje_seguro(string $tipo) {
    if (isset($_GET[$tipo])) {
        // Sanitiza la entrada de URL
        $mensaje = htmlspecialchars($_GET[$tipo]);
        // Determina el estilo
        $style = ($tipo === 'mensaje') ? 'color: green;' : 'color: red;';
        
        echo "<p style='{$style} text-align: center; font-weight: bold;'>".$mensaje."</p>";
    }
}

// --- Renderizado de Mensajes ---

// Mostrar mensajes de éxito o error de la lógica del controlador (GET)
mostrar_mensaje_seguro('mensaje');
mostrar_mensaje_seguro('error');

// Mostrar errores de la base de datos o de la lógica de obtención de datos (Internos)
if ($error_db !== null) {
    echo "<p style='color: red; text-align: center; font-weight: bold;'>".$error_db."</p>";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Servicios</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    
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

        .tabla-servicios {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-servicios thead th {
            background: var(--gradient-primary);
            color: var(--color-white);
            padding: 1.25rem 1rem;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }

        .tabla-servicios tbody td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid var(--color-gray-200);
            vertical-align: middle;
            color: var(--color-text);
        }

        .servicio-row {
            transition: var(--transition);
            cursor: pointer;
        }

        .servicio-row:hover {
            background: var(--color-light);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        .codigo-cell {
            font-weight: 700;
            color: var(--color-primary);
            font-family: monospace;
        }

        .servicio-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .servicio-avatar {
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

        .servicio-details {
            flex: 1;
        }

        .servicio-name {
            font-weight: 600;
            color: var(--color-text);
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
        }

        .servicio-desc {
            font-size: 0.8rem;
            color: var(--color-text-light);
        }

        .modalidad-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .modalidad-presencial {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
        }

        .modalidad-virtual {
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }

        .modalidad-hibrida {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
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

            .tabla-servicios thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.75rem;
            }

            .tabla-servicios tbody td {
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

            .servicio-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .servicio-avatar {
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

            .tabla-servicios thead th {
                padding: 0.875rem 0.75rem;
            }

            .tabla-servicios tbody td {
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
    </style>
</head>
<body>

<header>
    <nav class="hi">
        <img src="../img/clinica_salus.png" alt="Logo Clínica Salus">
        <h1>Gestión de Servicios</h1>
        <a href="../menus/menu_admin.php" title="Volver al Menú">⬅</a>
    </nav>
</header>

<div class="contenedor-gestion">
    <div class="page-section">
        <div class="section-header">
            <h2>Agregar Nuevo Servicio</h2>
            <p>Complete la información para registrar un nuevo servicio médico</p>
        </div>
        <form method="POST" action="../../controller/gestion_servicios.controller.php">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-grid">
                <div class="form-group">
                    <input type="text" id="nom_ser" name="nom_ser" placeholder="Nombre del Servicio" required maxlength="100" class="form-control">
                    <span class="form-icon">🏥</span>
                </div>
                <div class="form-group">
                    <input type="text" id="des_ser" name="des_ser" placeholder="Descripción del Servicio" maxlength="255" class="form-control">
                    <span class="form-icon">📝</span>
                </div>
                <div class="form-group">
                    <select id="mod_ser" name="mod_ser" class="form-control">
                        <option value="">Seleccionar Modalidad (Opcional)</option>
                        <option value="Presencial">Presencial</option>
                        <option value="Virtual">Virtual</option>
                        <option value="Híbrida">Híbrida</option>
                    </select>
                    <span class="form-icon">📍</span>
                </div>
            </div>
            <button type="submit" class="btn-primary">
                <i class="fas fa-plus"></i>
                Agregar Servicio
            </button>
        </form>
    </div>

    <?php if ($mostrar_editar && $servicio_a_editar): ?>
    <div class="page-section">
        <div class="section-header">
            <h2>Editar Servicio</h2>
            <p>Modifique la información del servicio seleccionado (Código: <?php echo htmlspecialchars($servicio_a_editar['cod_ser']); ?>)</p>
        </div>
        <form method="POST" action="../../controller/gestion_servicios.controller.php">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="cod_ser" value="<?php echo htmlspecialchars($servicio_a_editar['cod_ser']); ?>">
            <div class="form-grid">
                <div class="form-group">
                    <input type="text" name="nom_ser" placeholder="Nombre del Servicio" required
                           value="<?php echo htmlspecialchars($servicio_a_editar['nom_ser']); ?>" maxlength="100" class="form-control">
                    <span class="form-icon">🏥</span>
                </div>
                <div class="form-group">
                    <input type="text" name="des_ser" placeholder="Descripción del Servicio"
                           value="<?php echo htmlspecialchars($servicio_a_editar['des_ser'] ?? ''); ?>" maxlength="255" class="form-control">
                    <span class="form-icon">📝</span>
                </div>
                <div class="form-group">
                    <select name="mod_ser" class="form-control">
                        <option value="">Seleccionar Modalidad (Opcional)</option>
                        <option value="Presencial" <?php echo ($servicio_a_editar['mod_ser'] ?? '') === 'Presencial' ? 'selected' : ''; ?>>Presencial</option>
                        <option value="Virtual" <?php echo ($servicio_a_editar['mod_ser'] ?? '') === 'Virtual' ? 'selected' : ''; ?>>Virtual</option>
                        <option value="Híbrida" <?php echo ($servicio_a_editar['mod_ser'] ?? '') === 'Híbrida' ? 'selected' : ''; ?>>Híbrida</option>
                    </select>
                    <span class="form-icon">📍</span>
                </div>
            </div>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Cambios
                </button>
                <button type="button" onclick="window.location.href='servicios.php'" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="search-filter-container">
        <form method="GET" action="servicios.php" class="search-form">
            <input type="text" name="busqueda" placeholder="Buscar por nombre o descripción" 
                   value="<?php echo htmlspecialchars($busqueda ?? ''); ?>">
            <button type="submit">Buscar</button>
            <?php if ($busqueda): ?>
                <button type="button" onclick="window.location.href='servicios.php'">Limpiar Búsqueda</button>
            <?php endif; ?>
        </form>

        <form class="filter-form"></form>
    </div>

    <div class="page-section">
        <div class="section-header">
            <h3>Lista de Servicios (<?php echo count($servicios); ?> encontrados)</h3>
            <p>Administre todos los servicios médicos disponibles en el sistema</p>
        </div>
        <?php if (!empty($servicios)): ?>
        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Detalles</th>
                        <th>Modalidad</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($servicios as $servicio): ?>
                    <tr class="servicio-row">
                        <td class="codigo-cell"><?php echo htmlspecialchars($servicio['cod_ser']); ?></td>
                        <td class="servicio-info">
                            <div class="servicio-avatar">
                                <?php echo strtoupper(substr($servicio['nom_ser'], 0, 1)); ?>
                            </div>
                            <div class="servicio-details">
                                <div class="servicio-name"><?php echo htmlspecialchars($servicio['nom_ser']); ?></div>
                                <div class="servicio-desc">
                                    <?php echo htmlspecialchars($servicio['des_ser'] ?? 'Sin descripción'); ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($servicio['mod_ser']): ?>
                                <span class="modalidad-badge <?php
                                    $modalidad = strtolower($servicio['mod_ser']);
                                    switch($modalidad) {
                                        case 'presencial':
                                            echo 'modalidad-presencial';
                                            break;
                                        case 'virtual':
                                            echo 'modalidad-virtual';
                                            break;
                                        case 'híbrida':
                                        case 'hibrida':
                                            echo 'modalidad-hibrida';
                                            break;
                                        default:
                                            echo 'modalidad-presencial';
                                    }
                                ?>">
                                    <?php echo htmlspecialchars($servicio['mod_ser']); ?>
                                </span>
                            <?php else: ?>
                                <span class="modalidad-badge" style="background: var(--color-gray-200); color: var(--color-gray-600);">
                                    Sin especificar
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge status-completed">Disponible</span>
                        </td>
                        <td class="action-buttons">
                            <button type="button" onclick="location.href='servicios.php?editar=<?php echo htmlspecialchars($servicio['cod_ser']); ?>'" class="btn-icon btn-edit" title="Editar servicio">
                                <i class="fas fa-edit"></i> Editar
                            </button>
                            <button type="button" onclick="confirmDelete('<?php echo htmlspecialchars($servicio['cod_ser']); ?>', '<?php echo htmlspecialchars($servicio['nom_ser']); ?>')" class="btn-icon btn-delete" title="Eliminar servicio">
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
                <i class="fas fa-stethoscope"></i>
            </div>
            <h3>No se encontraron servicios</h3>
            <p>Intente ajustar su búsqueda o agregue nuevos servicios al sistema</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmDelete(servicioId, servicioName) {
    const result = confirm(`¿Estás seguro de que deseas eliminar el servicio "${servicioName}"?\n\nEsta acción no se puede deshacer.`);

    if (result) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../../controller/gestion_servicios.controller.php';

        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'accion';
        actionInput.value = 'eliminar';

        const servicioInput = document.createElement('input');
        servicioInput.type = 'hidden';
        servicioInput.name = 'cod_ser';
        servicioInput.value = servicioId;

        form.appendChild(actionInput);
        form.appendChild(servicioInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Add tooltips and hover effects
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to table rows
    const rows = document.querySelectorAll('.servicio-row');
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
