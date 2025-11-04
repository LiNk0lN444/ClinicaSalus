<?php
// Vista: app/view/servicios.php

// Iniciar sesión siempre es el primer paso
session_start();

// Rutas Relativas Robustas. Asume que esta vista está en app/view/
// ⚠️ NOTA: Asegúrate de que estas rutas son correctas en tu entorno.
require_once "../../model/gestion.servicios.php"; 
require_once "../../controller/funcion.php"; 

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
        /* [ ... Tu CSS se mantiene aquí ... ] */
        body {
            background-color: #0a2a36;
            font-family: 'Times New Roman', Times, serif;
            color: white;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #071c23;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
            background-color: #082129;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
        }

        h2 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        form input, form select {
            padding: 10px;
            border-radius: 6px;
            border: none;
            width: 100%;
            box-sizing: border-box;
            color: #333; /* Añadido para hacer visible el texto en inputs */
        }

        form button {
            grid-column: span 2;
            background-color: #0099cc;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        form button:hover {
            background-color: #007299;
        }

        small {
            font-size: 12px;
            color: #ccc;
        }

        .edit-form {
            border: 2px solid #444;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
            background-color: #0c2f3d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #0f3c4d;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }

        table th {
            background-color: #09576e;
        }

        .btn-delete, .btn-edit {
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background-color: #f39c12;
        }

        .btn-delete {
            background-color: #e74c3c;
        }

        .btn-edit:hover {
            background-color: #d68910;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .acciones form {
            margin: 0;
        }
        .contenedor-gestion {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }
        .search-filter-container {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            align-items: flex-start;
        }

        .search-form, .filter-form {
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #ddd;
            color: #333;
        }
        .filter-form {
            display: none; 
        }

        .search-form input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 10px;
            width: 300px;
            color: #333;
        }

        .search-form button, .filter-form button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-form button:hover, .filter-form button:hover {
            background-color: #0056b3;
        }

        .filter-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .filter-form input[type="checkbox"] {
            margin-right: 5px;
        }

        /* Tabla */
        .tabla-servicios { 
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .tabla-centro {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        nav {
            background-color: #071c23;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .nav-left, .nav-right {
            display: flex;
            align-items: center;
        }

        nav a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: inline-block;
        }

        nav a:hover {
            background-color: #004f84;
        }
    </style>
</head>
<body>

<header>
    <nav class="hi">
        <img src="../img/vit.png" style="width: 120px;" alt="Logo Vitalis">
        <h1>Gestión de Servicios</h1>
        <a href="../menus/menu_admin.php" title="Volver al Menú">⬅</a>
    </nav>
</header>

<div class="contenedor-gestion">
    
    <h2>Agregar Nuevo Servicio</h2>
    <form method="POST" action="../../controller/gestion_servicios.controller.php">
        <input type="hidden" name="accion" value="agregar">

        <input type="text" id="nom_ser" name="nom_ser" placeholder="Nombre del Servicio" required maxlength="100">
        <input type="text" id="des_ser" name="des_ser" placeholder="Descripción del Servicio" maxlength="255">
        <input type="text" id="mod_ser" name="mod_ser" placeholder="Modalidad del Servicio" maxlength="50">

        <button type="submit">Agregar Servicio</button>
    </form>

    <?php if ($mostrar_editar && $servicio_a_editar): ?>
    <h2>Editar Servicio (Código: <?php echo htmlspecialchars($servicio_a_editar['cod_ser']); ?>)</h2>
    <form id="formEditarServicio" class="edit-form" method="POST" action="../../controller/gestion_servicios.controller.php">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="cod_ser" value="<?php echo htmlspecialchars($servicio_a_editar['cod_ser']); ?>">

        <input type="text" name="nom_ser" placeholder="Nombre del Servicio" required 
               value="<?php echo htmlspecialchars($servicio_a_editar['nom_ser']); ?>" maxlength="100">
        <input type="text" name="des_ser" placeholder="Descripción del Servicio" 
               value="<?php echo htmlspecialchars($servicio_a_editar['des_ser'] ?? ''); ?>" maxlength="255">
        <input type="text" name="mod_ser" placeholder="Modalidad del Servicio" 
               value="<?php echo htmlspecialchars($servicio_a_editar['mod_ser'] ?? ''); ?>" maxlength="50">

        <button type="submit" style="grid-column: span 1;">Guardar Cambios</button>
        <button type="button" onclick="window.location.href='servicios.php'" style="grid-column: span 1; background-color: #555;">Cancelar</button>
    </form>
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

    <div>
        <h3>Lista de Servicios (<?php echo count($servicios); ?> encontrados)</h3>
        <div class="tabla-centro">
            <table class="tabla-servicios">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre del Servicio</th>
                        <th>Descripción</th>
                        <th>Modalidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($servicios)): ?>
                        <?php foreach ($servicios as $servicio): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($servicio['cod_ser']); ?></td>
                                <td><?php echo htmlspecialchars($servicio['nom_ser']); ?></td>
                                <td><?php echo htmlspecialchars($servicio['des_ser'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($servicio['mod_ser'] ?? 'N/A'); ?></td>
                                <td class="acciones">
                                    <a href="servicios.php?editar=<?php echo htmlspecialchars($servicio['cod_ser']); ?>" class="btn-edit" title="Editar Servicio">🖍</a>
                                    
                                    <form method="POST" action="../../controller/gestion_servicios.controller.php">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="cod_ser" value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>">
                                        <button type="submit" class="btn-delete" title="Eliminar Servicio"
                                                onclick="return confirm('¿Estás seguro de eliminar el servicio: <?php echo htmlspecialchars($servicio['nom_ser']); ?>? Esta acción es irreversible.')">✖</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No se encontraron servicios que coincidan con la búsqueda.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>