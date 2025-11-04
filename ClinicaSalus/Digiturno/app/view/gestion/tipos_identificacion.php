<?php
// Vista: app/view/tipos_identificacion.php

session_start();

// Rutas a los archivos requeridos (asegúrate de que las rutas sean correctas)
require_once "../../model/gestion.tipos_identificacion.php"; 
require_once "../../controller/funcion.php"; // Si este archivo es necesario para la DB/conexión, mantenlo

// --- Lógica de Procesamiento PHP: Recolección y Saneamiento de Datos ---

// 1. Saneamiento de la entrada de búsqueda
$busqueda = isset($_GET['busqueda']) ? htmlspecialchars(trim($_GET['busqueda'])) : null;

// 2. Obtener lista de tipos de identificación
$tipos_identificacion = [];
try {
    // Asumiendo que TipoIdentificacion::listar maneja la conexión y la búsqueda
    $tipos_identificacion = TipoIdentificacion::listar($busqueda);
} catch (Exception $e) {
    // Manejo básico de errores de BD/Modelo
    $error_db = "Error al listar tipos de identificación: " . $e->getMessage();
}

// 3. Preparar la edición
$tipo_identificacion_a_editar = null;
$mostrar_editar = false;
$id_editar = $_GET['editar'] ?? null; // Null Coalescing Operator (PHP 7+)

if ($id_editar !== null && is_numeric($id_editar)) {
    $id_editar_int = (int)$id_editar;
    try {
        $tipo_identificacion_a_editar = TipoIdentificacion::obtenerPorId($id_editar_int);

        if (!$tipo_identificacion_a_editar) {
            $error_db = "Tipo de Identificación con ID " . htmlspecialchars($id_editar) . " no encontrado para editar.";
        } else {
            $mostrar_editar = true;
        }
    } catch (Exception $e) {
        $error_db = "Error al obtener el tipo de identificación para editar: " . $e->getMessage();
    }
}

// 4. Función para mostrar mensajes (Mejora: previene XSS)
function mostrar_mensaje_seguro(string $tipo) {
    if (isset($_GET[$tipo])) {
        $mensaje = htmlspecialchars($_GET[$tipo]);
        $style = ($tipo === 'mensaje') ? 'color: green;' : 'color: red;';
        echo "<p style='{$style} text-align: center; font-weight: bold;'>".$mensaje."</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Tipos de Identificación</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    
    <style>
        /* El estilo CSS (omitiendo por brevedad, pero se mantiene el original) */
        body { background-color: #0a2a36; font-family: 'Times New Roman', Times, serif; color: white; margin: 0; padding: 0; }
        header { background-color: #071c23; padding: 20px; text-align: center; }
        header h1 { margin: 0; }
        .contenedor-gestion { max-width: 1100px; margin: auto; padding: 20px; background-color: #082129; border-radius: 15px; box-shadow: 0 0 15px rgba(0,0,0,0.6); }
        h2 { border-bottom: 1px solid #ccc; padding-bottom: 8px; margin-bottom: 20px; }
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-bottom: 30px; }
        form input, form select { padding: 10px; border-radius: 6px; border: none; width: 100%; box-sizing: border-box; color: #333; }
        form button { grid-column: span 2; background-color: #0099cc; color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: background-color 0.3s; }
        form button:hover { background-color: #007299; }
        .edit-form { border: 2px solid #444; padding: 20px; margin-top: 20px; border-radius: 10px; background-color: #0c2f3d; }
        table { width: 100%; border-collapse: collapse; background-color: #0f3c4d; }
        table th, table td { padding: 12px; text-align: center; border-bottom: 1px solid #ccc; }
        table th { background-color: #09576e; }
        .btn-delete, .btn-edit { padding: 6px 12px; border-radius: 5px; color: white; border: none; cursor: pointer; }
        .btn-edit { background-color: #f39c12; }
        .btn-delete { background-color: #e74c3c; }
        .acciones { display: flex; justify-content: center; gap: 10px; }
        .search-filter-container { display: flex; gap: 20px; margin-bottom: 20px; align-items: flex-start; }
        .search-form { padding: 15px; background-color: #f9f9f9; border-radius: 8px; border: 1px solid #ddd; color: #333; }
        .search-form input[type="text"] { padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-right: 10px; width: 300px; color: #333; }
        .search-form button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        nav { background-color: #071c23; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
        nav a { color: white; padding: 15px 20px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>

<header>
    <nav class="hi">
        <img src="../img/vit.png" style="width: 120px;" alt="Logo Vitalis">
        <h1>Gestión de Tipos de Identificación</h1>
        <a href="../menus/menu_admin.php" title="Volver al Menú">⬅</a>
    </nav>
</header>

<div class="contenedor-gestion">
    
    <?php 
    mostrar_mensaje_seguro('mensaje');
    mostrar_mensaje_seguro('error');
    if (isset($error_db)) {
        echo "<p style='color: red; text-align: center; font-weight: bold;'>".$error_db."</p>";
    }
    ?>

    <h2>Agregar Nuevo Tipo de Identificación</h2>
    <form method="POST" action="../../controller/gestion_tipos_identificacion.controller.php">
        <input type="hidden" name="accion" value="agregar">

        <input type="text" id="sigla_tiid" name="sigla_tiid" placeholder="Sigla (ej. CC, TI)" maxlength="2" required>
        <input type="text" id="nom_tiid" name="nom_tiid" placeholder="Nombre (ej. Cédula de Ciudadanía)" required>

        <button type="submit">Agregar Tipo</button>
    </form>

    <?php if ($mostrar_editar && $tipo_identificacion_a_editar): ?>
    <h2>Editar Tipo de Identificación</h2>
    <form id="formEditarTipoIdentificacion" class="edit-form" method="POST" action="../../controller/gestion_tipos_identificacion.controller.php">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="cod_tiid" value="<?php echo htmlspecialchars($tipo_identificacion_a_editar['cod_tiid']); ?>">

        <input type="text" name="sigla_tiid" placeholder="Sigla (ej. CC, TI)" maxlength="2" required 
               value="<?php echo htmlspecialchars($tipo_identificacion_a_editar['sigla_tiid']); ?>">
        <input type="text" name="nom_tiid" placeholder="Nombre (ej. Cédula de Ciudadanía)" required 
               value="<?php echo htmlspecialchars($tipo_identificacion_a_editar['nom_tiid']); ?>">

        <button type="submit" style="grid-column: span 1;">Guardar Cambios</button>
        <button type="button" onclick="window.location.href='tipos_identificacion.php'" style="grid-column: span 1; background-color: #555;">Cancelar</button>
    </form>
    <?php endif; ?>

    <div class="search-filter-container">
        <form method="GET" action="tipos_identificacion.php" class="search-form">
            <input type="text" name="busqueda" placeholder="Buscar por sigla o nombre" 
                   value="<?php echo htmlspecialchars($busqueda ?? ''); ?>">
            <button type="submit">Buscar</button>
            <?php if ($busqueda): ?>
                <button type="button" onclick="window.location.href='tipos_identificacion.php'">Limpiar Búsqueda</button>
            <?php endif; ?>
        </form>

        <div class="filter-form" style="display: none;"></div>
    </div>

    <div>
        <h3>Lista de Tipos de Identificación (<?php echo count($tipos_identificacion); ?> encontrados)</h3>
        <div class="tabla-centro">
            <table class="tabla-tipos-identificacion">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Sigla</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tipos_identificacion)): ?>
                        <?php foreach ($tipos_identificacion as $tipo): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($tipo['cod_tiid']); ?></td>
                                <td><?php echo htmlspecialchars($tipo['sigla_tiid']); ?></td>
                                <td><?php echo htmlspecialchars($tipo['nom_tiid']); ?></td>
                                <td class="acciones">
                                    <a href="tipos_identificacion.php?editar=<?php echo htmlspecialchars($tipo['cod_tiid']); ?>" class="btn-edit" title="Editar Tipo">🖍</a>
                                    
                                    <form method="POST" action="../../controller/gestion_tipos_identificacion.controller.php">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="cod_tiid" value="<?php echo htmlspecialchars($tipo['cod_tiid']); ?>">
                                        <button type="submit" class="btn-delete" title="Eliminar Tipo"
                                                onclick="return confirm('¿Estás seguro de eliminar el tipo de identificación: <?php echo htmlspecialchars($tipo['nom_tiid']); ?>?')">✖</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No se encontraron tipos de identificación.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>