<?php
// Vista: app/view/turnos.php

session_start();

// --- Requerimientos del Modelo/Controlador ---
require_once "../../model/gestion.turnos.php";
require_once "../../model/gestion.servicios.php";
require_once "../../model/gestion.usuarios.php"; // Para obtener la lista de usuarios (pacientes)
require_once "../../controller/funcion.php"; // Archivo de conexión/funciones genéricas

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
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        /* CSS se mantiene idéntico al original, omitido aquí por brevedad. */
        /* ... Estilos originales ... */
        body { background-color: #0a2a36; font-family: 'Times New Roman', Times, serif; color: white; margin: 0; padding: 0; }
        header { background-color: #071c23; padding: 20px; text-align: center; }
        .contenedor-gestion { max-width: 1100px; margin: auto; padding: 20px; background-color: #082129; border-radius: 15px; box-shadow: 0 0 15px rgba(0,0,0,0.6); }
        form input, form select { color: #333; }
        .edit-form { background-color: #0c2f3d; }
        table { background-color: #0f3c4d; }
        table th { background-color: #09576e; }
        .search-filter-container { display: flex; gap: 20px; margin-bottom: 20px; align-items: flex-start; flex-wrap: wrap; }
        .search-form, .filter-form { padding: 15px; background-color: #f9f9f9; border-radius: 8px; border: 1px solid #ddd; color: #333; flex-grow: 1; min-width: 280px; }
        nav { background-color: #071c23; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
        /* ... Fin Estilos originales ... */
    </style>
</head>
<body>

<header>
    <nav class="hi">
        <img src="../img/vit.png" style="width: 120px;" alt="Logo Vitalis">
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
    <h2>Editar Turno</h2>
    <form id="formEditarTurno" class="edit-form" method="POST" action="../../controller/gestion_turnos.controller.php">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="cod_tur" value="<?php echo htmlspecialchars($turno_a_editar['cod_tur']); ?>">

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

        <label for="edit_cod_usu">Usuario:</label>
        <select id="edit_cod_usu" name="cod_usu" required>
            <option value="">Seleccione un Usuario (Paciente)</option>
            <?php foreach ($usuarios_disponibles as $usuario): ?>
                <option value="<?php echo htmlspecialchars($usuario['cod_usu']); ?>"
                    <?php echo ($turno_a_editar['cod_usu'] == $usuario['cod_usu']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu'] . ' (' . $usuario['numId_usu'] . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="edit_cod_med">Médico Asignado:</label>
        <select id="edit_cod_med" name="cod_med">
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

        <label for="edit_fecha_tur">Fecha:</label>
        <input type="date" id="edit_fecha_tur" name="fecha_tur" required 
               value="<?php echo htmlspecialchars($turno_a_editar['fecha_tur']); ?>">

        <label for="edit_hora_tur">Hora:</label>
        <input type="time" id="edit_hora_tur" name="hora_tur" required 
               value="<?php echo htmlspecialchars($turno_a_editar['hora_tur']); ?>">

        <button type="submit" style="grid-column: span 1;">Guardar Cambios</button>
        <button type="button" onclick="window.location.href='turnos.php'" style="grid-column: span 1; background-color: #555;">Cancelar</button>
    </form>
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

    <div>
        <h3>Lista de Turnos (<?php echo count($turnos); ?> encontrados)</h3>
        <div class="tabla-centro">
            <table class="tabla-turnos">
                <thead>
                    <tr>
                        <th>Código Turno</th>
                        <th>Servicio</th>
                        <th>Usuario (Paciente)</th>
                        <th>Médico Asignado</th> 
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
                                <td><?php echo htmlspecialchars($turno['nom_paciente'] . ' ' . $turno['ape_paciente']); ?></td>
                                <td>
                                    <?php
                                    // Saneamiento de la salida del nombre del médico
                                    echo htmlspecialchars($turno['nom_medico'] ? $turno['nom_medico'] . ' ' . $turno['ape_medico'] : 'N/A');
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($turno['fecha_tur']); ?></td>
                                <td><?php echo htmlspecialchars($turno['hora_tur']); ?></td>
                                <td class="acciones">
                                    <a href="turnos.php?editar=<?php echo htmlspecialchars($turno['cod_tur']); ?>" class="btn-edit" title="Editar Turno">🖍</a>
                                    
                                    <form method="POST" action="../../controller/gestion_turnos.controller.php">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="cod_tur" value="<?php echo htmlspecialchars($turno['cod_tur']); ?>">
                                        <button type="submit" class="btn-delete" title="Eliminar Turno"
                                                onclick="return confirm('¿Estás seguro de eliminar el turno para el paciente <?php echo htmlspecialchars($turno['nom_paciente']); ?>?')">✖</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7">No se encontraron turnos.</td></tr> 
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>