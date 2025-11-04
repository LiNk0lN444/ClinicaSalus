<?php
session_start();

require_once "../../coneccion/conexion.php";
require_once "../../model/gestion.usuarios.php";

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;
$roles_filtrados = isset($_GET['roles']) && is_array($_GET['roles']) ? $_GET['roles'] : [];

try {
    $usuarios = Usuario::listar($busqueda, $roles_filtrados);
} catch (Exception $e) {
    error_log("Error in Usuario::listar: " . $e->getMessage());
    $usuarios = [];
}

if (isset($_GET['mensaje'])) {
    echo "<p style='color: green;'>".$_GET['mensaje']."</p>";
}
if (isset($_GET['error'])) {
    echo "<p style='color: red;'>".$_GET['error']."</p>";
}

$usuario_a_editar = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    try {
        $usuario_a_editar = Usuario::obtenerPorId($id_editar);
    } catch (Exception $e) {
        error_log("Error in Usuario::obtenerPorId: " . $e->getMessage());
        $usuario_a_editar = null;
    }

    if (!$usuario_a_editar) {
        echo "<p style='color: red;'>Usuario no encontrado para editar.</p>";
    } else {
        $mostrar_editar = true;
    }
} else {
    $mostrar_editar = false;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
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

        .section-header p {
            font-size: 1.1rem;
            color: var(--color-text-light);
            max-width: 600px;
            margin: 0 auto;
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

        .form-note {
            font-size: 0.85rem;
            color: var(--color-text-light);
            margin-top: 0.75rem;
            display: block;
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

        .edit-form button[style*='background-color: #6c757d'] {
            background: var(--color-gray-600);
        }

        .edit-form button[style*='background-color: #6c757d']:hover {
            background: var(--color-gray-700);
        }

        small {
            font-size: 0.85rem;
            color: var(--color-text-light);
            margin-top: 0.5rem;
            display: block;
        }

        .search-filter-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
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

        .filter-form input[type="checkbox"] {
            margin-right: 0.5rem;
        }

        .filter-form center {
            margin-top: 1rem;
        }

        .search-form center {
            margin-top: 1rem;
        }

        .search-form button, .filter-form button {
            align-self: center;
            width: 120px;
        }

        .tabla-centro {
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

        table th, table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--color-gray-200);
        }

        table th {
            background: var(--gradient-primary);
            color: var(--color-white);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table tj {
            transition: var(--transition);
        }

        table tr:hover {
            background: var(--color-light);
        }

        .acciones {
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 0.5rem;
        }

        .acciones form {
            margin: 0;
        }

        .btn-delete, .btn-edit {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            color: var(--color-white);
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
        }

        .btn-edit {
            background: var(--color-warning);
        }

        .btn-edit:hover {
            background: #e0a800;
            transform: scale(1.05);
        }

        .btn-delete {
            background: var(--color-danger);
        }

        .btn-delete:hover {
            background: #c82333;
            transform: scale(1.05);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            /* Mobile Small */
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
                padding: 1.5rem;
                gap: 1.5rem;
            }

            .search-form input {
                padding: 0.875rem;
            }

            .search-form button, .filter-form button {
                padding: 0.875rem;
                width: 100px;
            }

            table {
                font-size: 0.85rem;
            }

            table th, table td {
                padding: 0.5rem;
            }

            .acciones {
                flex-direction: column;
                gap: 0.25rem;
            }

            .btn-delete, .btn-edit {
                padding: 0.4rem 0.75rem;
                font-size: 0.9rem;
            }

            header nav h1 {
                font-size: 1.4rem;
            }

            header nav img {
                width: 100px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            /* Mobile Large / Tablet Small */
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
            }

            table th, table td {
                padding: 0.75rem 0.75rem;
            }

            .acciones {
                gap: 0.75rem;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            /* Tablet / Desktop Small */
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

            .search-form button, .filter-form button {
                width: 140px;
            }
        }

        @media (min-width: 1025px) and (max-width: 1440px) {
            /* Desktop Medium */
            .form-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 2rem;
            }
        }

        @media (min-width: 1441px) {
            /* Desktop Large */
            .contenedor-gestion {
                padding: 130px 2rem 4rem;
            }

            .form-grid {
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                gap: 2.5rem;
            }

            .search-filter-container {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
            }

            .search-form button, .filter-form button {
                width: 160px;
                padding: 1.2rem;
                font-size: 1.1rem;
            }
        }

        /* Print Styles */
        @media print {
            header, .search-filter-container, .acciones {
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

        /* User List Styles */
        .user-list-container {
            width: 100%;
        }

        .view-toggle {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--color-gray-300);
            background: var(--color-white);
            border-radius: var(--border-radius);
            font-weight: 600;
            color: var(--color-text);
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .view-btn:hover, .view-btn.active {
            border-color: var(--color-primary);
            background: var(--gradient-primary);
            color: var(--color-white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .view-btn i {
            font-size: 1.1rem;
        }

        .table-view, .cards-view {
            display: none;
        }

        .table-view.active, .cards-view.active {
            display: block;
            animation: fadeInScale 0.5s ease-out;
        }

        .table-container {
            background: var(--color-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
        }

        .user-table thead th {
            background: var(--gradient-primary);
            color: var(--color-white);
            padding: 1.25rem 1rem;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }

        .user-table tbody td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid var(--color-gray-200);
            vertical-align: middle;
        }

        .user-row {
            transition: var(--transition);
            cursor: pointer;
        }

        .user-row:hover {
            background: var(--color-light);
            transform: scale(1.02);
            box-shadow: var(--shadow-md);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .user-details {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: var(--color-text);
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }

        .user-id {
            font-size: 0.85rem;
            color: var(--color-text-light);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--color-text-light);
        }

        .contact-item i {
            color: var(--color-primary);
            width: 16px;
        }

        .status-badge, .role-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            display: inline-block;
        }

        .status-badge {
            background: rgba(40, 167, 69, 0.1);
            color: var(--color-success);
        }

        .status-inactivo, .status-badge.status-inactivo {
            background: rgba(220, 53, 69, 0.1);
            color: var(--color-danger);
        }

        .role-badge {
            background: var(--color-gray-200);
            color: var(--color-text);
        }

        .role-administrador, .role-badge.role-administrador {
            background: rgba(255, 193, 7, 0.2);
            color: #856404;
        }

        .role-medico, .role-badge.role-medico {
            background: rgba(0, 123, 255, 0.1);
            color: var(--color-primary);
        }

        .role-paciente, .role-badge.role-paciente {
            background: rgba(40, 167, 69, 0.1);
            color: var(--color-success);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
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

        /* Cards View */
        .user-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .user-card {
            background: var(--color-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: var(--transition);
            position: relative;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .user-card::before {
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

        .user-card:hover::before {
            transform: scaleX(1);
        }

        .card-header {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--color-gray-50);
        }

        .user-avatar-card {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            font-weight: 700;
            font-size: 1.3rem;
        }

        .card-status {
            font-size: 0.8rem;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-name {
            margin: 0 0 1rem 0;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-text);
        }

        .card-info {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--color-text-light);
        }

        .info-item i {
            color: var(--color-primary);
            width: 18px;
            text-align: center;
        }

        .card-actions {
            padding: 1rem 1.5rem;
            background: var(--color-gray-50);
            display: flex;
            gap: 0.75rem;
            justify-content: center;
        }

        .card-actions .btn-icon {
            flex: 1;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* Empty State */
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
                    <img src="../img/clinica_salus.png" style="width: 120px;">
        <h1>Gestión de Usuarios</h1>
      <a href="../menus/menu_admin.php">⬅</a>
  </nav>
</header>

<div class="contenedor-gestion">
    <div class="page-section">
        <div class="section-header">
            <h2>Agregar Nuevo Usuario</h2>
            <p>Complete los datos para crear una nueva cuenta de usuario</p>
        </div>
        <form method="POST" action="../../controller/gestion_usuarios.controller.php">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-grid">
                <div class="form-group">
                    <input type="text" id="nombre" name="nom_usu" placeholder="Nombre" required class="form-control">
                    <span class="form-icon">👤</span>
                </div>
                <div class="form-group">
                    <input type="text" id="apellido" name="ape_usu" placeholder="Apellido" required class="form-control">
                    <span class="form-icon">👤</span>
                </div>
                <div class="form-group">
                    <input type="text" id="numId" name="numId_usu" placeholder="Número de Identificación" required class="form-control">
                    <span class="form-icon">🆔</span>
                </div>
                <div class="form-group">
                    <select id="tipo_identificacion" name="cod_tiid" required class="form-control form-select">
                        <option value="">Seleccione tipo de identificación</option>
                        <?php
                        try {
                            $conexion = conectarBD();
                            $sqlTiposIdAgregar = "SELECT cod_tiid, nom_tiid FROM tipoidentificacion";
                            $resultadoTiposIdAgregar = $conexion->query($sqlTiposIdAgregar);
                            if ($resultadoTiposIdAgregar->num_rows > 0) {
                                while ($filaTipoIdAgregar = $resultadoTiposIdAgregar->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($filaTipoIdAgregar['cod_tiid']) . '">' . htmlspecialchars($filaTipoIdAgregar['nom_tiid']) . '</option>';
                                }
                            }
                            $conexion->close();
                        } catch (Exception $e) {
                            error_log("Error loading tipos_identificacion: " . $e->getMessage());
                        }
                        ?>
                    </select>
                    <span class="form-icon">📋</span>
                </div>
                <div class="form-group">
                    <input type="email" id="correo" name="cor_usu" placeholder="Correo electrónico" required class="form-control">
                    <span class="form-icon">📧</span>
                </div>
                <div class="form-group">
                    <input type="text" id="telefono" name="tel_usu" placeholder="Teléfono" class="form-control">
                    <span class="form-icon">📞</span>
                </div>
                <div class="form-group">
                    <input type="text" id="direccion" name="dir_usu" placeholder="Dirección" class="form-control">
                    <span class="form-icon">🏠</span>
                </div>
                <div class="form-group">
                    <input type="date" id="fechaNacimiento" name="fechaNa_usu" class="form-control">
                    <span class="form-icon">🎂</span>
                </div>
                <div class="form-group">
                    <select id="rol" name="cod_rol" required class="form-control form-select">
                        <option value="">Seleccione un rol</option>
                        <?php
                        try {
                            $conexion = conectarBD();
                            $sqlRolesAgregar = "SELECT cod_rol, nom_rol FROM rol";
                            $resultadoRolesAgregar = $conexion->query($sqlRolesAgregar);
                            if ($resultadoRolesAgregar->num_rows > 0) {
                                while ($filaRolAgregar = $resultadoRolesAgregar->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($filaRolAgregar['cod_rol']) . '">' . htmlspecialchars($filaRolAgregar['nom_rol']) . '</option>';
                                }
                            }
                            $conexion->close();
                        } catch (Exception $e) {
                            error_log("Error loading roles: " . $e->getMessage());
                        }
                        ?>
                    </select>
                    <span class="form-icon">👤</span>
                </div>
                <div class="form-group">
                    <select id="estado" name="cod_est" required class="form-control form-select">
                        <option value="">Seleccione estado</option>
                        <?php
                        try {
                            $conexion = conectarBD();
                            $sqlEstadosAgregar = "SELECT cod_est, nom_est FROM estado";
                            $resultadoEstadosAgregar = $conexion->query($sqlEstadosAgregar);
                            if ($resultadoEstadosAgregar->num_rows > 0) {
                                while ($filaEstadoAgregar = $resultadoEstadosAgregar->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($filaEstadoAgregar['cod_est']) . '">' . htmlspecialchars($filaEstadoAgregar['nom_est']) . '</option>';
                                }
                            }
                            $conexion->close();
                        } catch (Exception $e) {
                            error_log("Error loading estados: " . $e->getMessage());
                        }
                        ?>
                    </select>
                    <span class="form-icon">⚡</span>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <input type="password" id="contrasena" name="con_usu" placeholder="Contraseña" required class="form-control">
                    <span class="form-icon">🔒</span>
                    <small class="form-note">Máximo 10 caracteres. Debe contener letras y números.</small>
                </div>
            </div>
            <button type="submit" class="btn-primary">
                Agregar Usuario
            </button>
        </form>
    </div>

    <?php if ($mostrar_editar && $usuario_a_editar): ?>
    <div class="page-section edit-section">
        <div class="section-header">
            <h2>Editar Usuario</h2>
            <p>Modifique los datos del usuario seleccionado</p>
        </div>
        <form id="formEditarUsuario" method="POST" action="../../controller/gestion_usuarios.controller.php">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="cod_usu" value="<?php echo htmlspecialchars($usuario_a_editar['cod_usu']); ?>">
            <div class="form-grid">
                <div class="form-group">
                    <input type="text" name="nom_usu" placeholder="Nombre" required class="form-control" value="<?php echo htmlspecialchars($usuario_a_editar['nom_usu'] ?? ''); ?>">
                    <span class="form-icon">👤</span>
                </div>
                <div class="form-group">
                    <input type="text" name="ape_usu" placeholder="Apellido" required class="form-control" value="<?php echo htmlspecialchars($usuario_a_editar['ape_usu'] ?? ''); ?>">
                    <span class="form-icon">👤</span>
                </div>
                <div class="form-group">
                    <input type="text" name="numId_usu" placeholder="Número de Identificación" required class="form-control" value="<?php echo htmlspecialchars($usuario_a_editar['numId_usu'] ?? ''); ?>">
                    <span class="form-icon">🆔</span>
                </div>
                <div class="form-group">
                    <select name="cod_tiid" required class="form-control form-select">
                        <option value="">Seleccione tipo de identificación</option>
                        <?php
                        try {
                            $conexion = conectarBD();
                            $sqlTiposIdEditar = "SELECT cod_tiid, nom_tiid FROM tipoidentificacion";
                            $resultadoTiposIdEditar = $conexion->query($sqlTiposIdEditar);
                            if ($resultadoTiposIdEditar && $resultadoTiposIdEditar->num_rows > 0) {
                                while ($filaTipoIdEditar = $resultadoTiposIdEditar->fetch_assoc()) {
                                    $selectedTipoId = ($usuario_a_editar['cod_tiid'] == $filaTipoIdEditar['cod_tiid']) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($filaTipoIdEditar['cod_tiid']) . '" ' . $selectedTipoId . '>' . htmlspecialchars($filaTipoIdEditar['nom_tiid']) . '</option>';
                                }
                            }
                            $conexion->close();
                        } catch (Exception $e) {
                            error_log("Error loading tipos_identificacion in edit form: " . $e->getMessage());
                            echo '<option value="">Error al cargar tipos de identificación</option>';
                        }
                        ?>
                    </select>
                    <span class="form-icon">📋</span>
                </div>
                <div class="form-group">
                    <input type="email" name="cor_usu" placeholder="Correo electrónico" required class="form-control" value="<?php echo htmlspecialchars($usuario_a_editar['cor_usu'] ?? ''); ?>">
                    <span class="form-icon">📧</span>
                </div>
                <div class="form-group">
                    <input type="text" name="tel_usu" placeholder="Teléfono" class="form-control" value="<?php echo htmlspecialchars($usuario_a_editar['tel_usu'] ?? ''); ?>">
                    <span class="form-icon">📞</span>
                </div>
                <div class="form-group">
                    <input type="text" name="dir_usu" placeholder="Dirección" class="form-control" value="<?php echo htmlspecialchars($usuario_a_editar['dir_usu'] ?? ''); ?>">
                    <span class="form-icon">🏠</span>
                </div>
                <div class="form-group">
                    <input type="date" name="fechaNa_usu" class="form-control" value="<?php echo htmlspecialchars($usuario_a_editar['fechaNa_usu'] ?? ''); ?>">
                    <span class="form-icon">🎂</span>
                </div>
                <div class="form-group">
                    <select name="cod_rol" required class="form-control form-select">
                        <option value="">Seleccione un rol</option>
                        <?php
                        try {
                            $conexion = conectarBD();
                            $sqlRolesEditar = "SELECT cod_rol, nom_rol FROM rol";
                            $resultadoRolesEditar = $conexion->query($sqlRolesEditar);
                            if ($resultadoRolesEditar && $resultadoRolesEditar->num_rows > 0) {
                                while ($filaRolEditar = $resultadoRolesEditar->fetch_assoc()) {
                                    $selectedRol = ($usuario_a_editar['cod_rol'] == $filaRolEditar['cod_rol']) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($filaRolEditar['cod_rol']) . '" ' . $selectedRol . '>' . htmlspecialchars($filaRolEditar['nom_rol']) . '</option>';
                                }
                            }
                            $conexion->close();
                        } catch (Exception $e) {
                            error_log("Error loading roles in edit form: " . $e->getMessage());
                            echo '<option value="">Error al cargar roles</option>';
                        }
                        ?>
                    </select>
                    <span class="form-icon">👤</span>
                </div>
                <div class="form-group">
                    <select name="cod_est" required class="form-control form-select">
                        <option value="">Seleccione estado</option>
                        <?php
                        try {
                            $conexion = conectarBD();
                            $sqlEstadosEditar = "SELECT cod_est, nom_est FROM estado";
                            $resultadoEstadosEditar = $conexion->query($sqlEstadosEditar);
                            if ($resultadoEstadosEditar && $resultadoEstadosEditar->num_rows > 0) {
                                while ($filaEstadoEditar = $resultadoEstadosEditar->fetch_assoc()) {
                                    $selectedEstado = ($usuario_a_editar['cod_est'] == $filaEstadoEditar['cod_est']) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($filaEstadoEditar['cod_est']) . '" ' . $selectedEstado . '>' . htmlspecialchars($filaEstadoEditar['nom_est']) . '</option>';
                                }
                            }
                            $conexion->close();
                        } catch (Exception $e) {
                            error_log("Error loading estados in edit form: " . $e->getMessage());
                            echo '<option value="">Error al cargar estados</option>';
                        }
                        ?>
                    </select>
                    <span class="form-icon">⚡</span>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <input type="password" name="con_usu" placeholder="Nueva Contraseña (opcional)" class="form-control" minlength="8" maxlength="255">
                    <span class="form-icon">🔒</span>
                    <small class="form-note">Dejar en blanco para mantener la contraseña actual. Mínimo 8 caracteres.</small>
                </div>
            </div>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <button type="submit" class="btn-primary">💾 Guardar Cambios</button>
                <button type="button" onclick="window.location.href='usuarios.php'" class="btn-secondary">❌ Cancelar</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="page-section search-section">
        <div class="section-header">
            <h2>Búsqueda y Filtros</h2>
            <p>Encuentra fácilmente los usuarios que necesitas</p>
        </div>
        <div class="search-filter-container">
            <form method="GET" action="usuarios.php" class="filter-form">
                <label>Filtrar por Rol:</label>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label><input type="checkbox" name="roles[]" value="1" <?php if (isset($_GET['roles']) && in_array(1, $_GET['roles'])) echo 'checked'; ?>> Administrador</label>
                    <label><input type="checkbox" name="roles[]" value="2" <?php if (isset($_GET['roles']) && in_array(2, $_GET['roles'])) echo 'checked'; ?>> Paciente</label>
                    <label><input type="checkbox" name="roles[]" value="11" <?php if (isset($_GET['roles']) && in_array(11, $_GET['roles'])) echo 'checked'; ?>> Médico</label>
                    <label><input type="checkbox" name="roles[]" value="4" <?php if (isset($_GET['roles']) && in_array(4, $_GET['roles'])) echo 'checked'; ?>> Auxiliar</label>
                    <label><input type="checkbox" name="roles[]" value="5" <?php if (isset($_GET['roles']) && in_array(5, $_GET['roles'])) echo 'checked'; ?>> Recepcionista</label>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">🔍 Filtrar</button>
            </form>
            <form method="GET" action="usuarios.php" class="search-form">
                <input type="text" name="busqueda" placeholder="Buscar por nombre, apellido, ID o correo" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>" class="form-control">
                <button type="submit" class="btn-primary" style="width: 100%;">🔍 Buscar</button>
            </form>
        </div>
    </div>

    <div class="page-section">
        <div class="section-header">
            <h2>Lista de Usuarios</h2>
            <p>Administra todos los usuarios registrados en el sistema</p>
        </div>
        <div class="user-list-container">
            <?php if (empty($usuarios)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>No se encontraron usuarios</h3>
                <p>Intente ajustar su búsqueda o filtros para encontrar resultados</p>
            </div>
            <?php else: ?>
            <div class="view-toggle">
                <button type="button" onclick="toggleView('table')" id="tableViewBtn" class="view-btn active">
                    <i class="fas fa-table"></i> Vista Tabla
                </button>
                <button type="button" onclick="toggleView('cards')" id="cardsViewBtn" class="view-btn">
                    <i class="fas fa-th"></i> Vista Tarjetas
                </button>
            </div>

            <div class="table-view active" id="tableContainer">
                <div class="table-container">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Contacto</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                            <tr class="user-row" data-user="<?php echo $usuario['cod_usu']; ?>">
                                <td class="user-info">
                                    <div class="user-avatar">
                                        <?php echo strtoupper(substr($usuario['nom_usu'], 0, 1) . substr($usuario['ape_usu'], 0, 1)); ?>
                                    </div>
                                    <div class="user-details">
                                        <div class="user-name"><?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu']); ?></div>
                                        <div class="user-id"><?php echo htmlspecialchars($usuario['numId_usu']); ?> - <?php echo htmlspecialchars($usuario['nom_tipo_identificacion'] ?? ''); ?></div>
                                    </div>
                                </td>
                                <td class="contact-info">
                                    <div class="contact-item">
                                        <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($usuario['cor_usu']); ?>
                                    </div>
                                    <div class="contact-item">
                                        <i class="fas fa-phone"></i> <?php echo htmlspecialchars($usuario['tel_usu'] ?? 'No registrado'); ?>
                                    </div>
                                </td>
                                <td><span class="role-badge role-<?php echo strtolower(str_replace(' ', '-', $usuario['nom_rol'])); ?>"><?php echo htmlspecialchars($usuario['nom_rol']); ?></span></td>
                                <td><span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $usuario['nom_estado'] ?? 'inactivo')); ?>"><?php echo htmlspecialchars($usuario['nom_estado'] ?? 'Inactivo'); ?></span></td>
                                <td class="acciones">
                                    <div class="action-buttons">
                                        <button type="button" onclick="location.href='usuarios.php?editar=<?php echo $usuario['cod_usu']; ?>'" class="btn-icon btn-edit" title="Editar usuario" data-tooltip="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" onclick="confirmDelete(<?php echo $usuario['cod_usu']; ?>, '<?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu']); ?>')" class="btn-icon btn-delete" title="Eliminar usuario" data-tooltip="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="cards-view" id="cardsContainer">
                <div class="user-cards-grid">
                    <?php foreach ($usuarios as $usuario): ?>
                    <div class="user-card">
                        <div class="card-header">
                            <div class="user-avatar-card">
                                <?php echo strtoupper(substr($usuario['nom_usu'], 0, 1) . substr($usuario['ape_usu'], 0, 1)); ?>
                            </div>
                            <div class="card-status">
                                <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $usuario['nom_estado'] ?? 'inactivo')); ?>"><?php echo htmlspecialchars($usuario['nom_estado'] ?? ''); ?></span>
                            </div>
                        </div>
                        <div class="card-content">
                            <h3 class="card-name"><?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu']); ?></h3>
                            <div class="card-info">
                                <div class="info-item">
                                    <i class="fas fa-id-card"></i>
                                    <span><?php echo htmlspecialchars($usuario['numId_usu']); ?> - <?php echo htmlspecialchars($usuario['nom_tipo_identificacion'] ?? ''); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-envelope"></i>
                                    <span><?php echo htmlspecialchars($usuario['cor_usu']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-phone"></i>
                                    <span><?php echo htmlspecialchars($usuario['tel_usu'] ?? 'No registrado'); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-user-tag"></i>
                                    <span class="role-badge role-<?php echo strtolower(str_replace(' ', '-', $usuario['nom_rol'])); ?>"><?php echo htmlspecialchars($usuario['nom_rol']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="card-actions">
                            <button type="button" onclick="location.href='usuarios.php?editar=<?php echo $usuario['cod_usu']; ?>'" class="btn-icon btn-edit">
                                <i class="fas fa-edit"></i> Editar
                            </button>
                            <button type="button" onclick="confirmDelete(<?php echo $usuario['cod_usu']; ?>, '<?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu']); ?>')" class="btn-icon btn-delete">
                                <i class="fas fa-trash-alt"></i> Eliminar
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
<script>
function toggleView(viewType) {
    const tableView = document.getElementById('tableContainer');
    const cardsView = document.getElementById('cardsContainer');
    const tableBtn = document.getElementById('tableViewBtn');
    const cardsBtn = document.getElementById('cardsViewBtn');

    // Remove active classes
    tableBtn.classList.remove('active');
    cardsBtn.classList.remove('active');
    tableView.classList.remove('active');
    cardsView.classList.remove('active');

    // Add active class to selected view
    if (viewType === 'table') {
        tableBtn.classList.add('active');
        tableView.classList.add('active');
    } else {
        cardsBtn.classList.add('active');
        cardsView.classList.add('active');
    }
}

function confirmDelete(userId, userName) {
    const result = confirm(`¿Estás seguro de que deseas eliminar al usuario "${userName}"?\n\nEsta acción no se puede deshacer.`);

    if (result) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../../controller/gestion_usuarios.controller.php';

        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'accion';
        actionInput.value = 'eliminar';

        const userInput = document.createElement('input');
        userInput.type = 'hidden';
        userInput.name = 'cod_usu';
        userInput.value = userId;

        form.appendChild(actionInput);
        form.appendChild(userInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Add tooltips and hover effects
document.addEventListener('DOMContentLoaded', function() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(function(elem) {
        elem.addEventListener('mouseenter', function(e) {
            showTooltip(e);
        });
        elem.addEventListener('mouseleave', function() {
            hideTooltip();
        });
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all user cards and rows
    document.querySelectorAll('.user-card, .user-row').forEach(card => {
        observer.observe(card);
    });
});

function showTooltip(event) {
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = event.target.getAttribute('data-tooltip');
    tooltip.style.position = 'absolute';
    tooltip.style.background = 'rgba(0, 0, 0, 0.8)';
    tooltip.style.color = 'white';
    tooltip.style.padding = '5px 10px';
    tooltip.style.borderRadius = '4px';
    tooltip.style.fontSize = '12px';
    tooltip.style.whiteSpace = 'nowrap';
    tooltip.style.zIndex = '1000';
    tooltip.style.top = event.pageY + 10 + 'px';
    tooltip.style.left = event.pageX + 10 + 'px';
    tooltip.style.pointerEvents = 'none';

    document.body.appendChild(tooltip);

    // Position tooltip correctly
    const rect = tooltip.getBoundingClientRect();
    if (rect.right > window.innerWidth) {
        tooltip.style.left = event.pageX - rect.width - 10 + 'px';
    }
    if (rect.bottom > window.innerHeight) {
        tooltip.style.top = event.pageY - rect.height - 10 + 'px';
    }
}

function hideTooltip() {
    const tooltips = document.querySelectorAll('.tooltip');
    tooltips.forEach(tooltip => tooltip.remove());
}
</script>
</html>
