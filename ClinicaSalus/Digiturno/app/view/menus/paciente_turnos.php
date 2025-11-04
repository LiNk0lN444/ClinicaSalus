<?php
session_start();

// Validar que el usuario esté logueado y obtener su ID.
if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
}
$cod_usu_paciente = $_SESSION['cod_usu'];
// Usar Clínica Vitalis para consistencia, asumiendo que ese es el nombre correcto.
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Paciente'; 

require_once "../../model/turno.php";
require_once "../../model/gestion.servicios.php";
require_once "../../controller/funcion.php";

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
    <title>Mis Turnos - Clínica Vitalis</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        /* Estilos Generales y Sticky Footer */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: url("../img/clinica.webp");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #003f6b;
        }
        
        /* Contenido Principal para Sticky Footer */
        .main-content {
            flex-grow: 1;
        }

        /* Cabecera y Navegación */
        header {
            background-color: #005b96;
            color: white;
            padding: 20px 40px;
            position: relative;
            min-height: 140px;
            display: flex;
            align-items: center;
        }

        .logo-img {
            position: absolute;
            top: 10px;
            left: 10px;
            height: 120px;
        }
        
        .header-text {
            padding-left: 150px;
        }
        
        header h1, header p {
            margin: 0;
            text-align: center;
        }

        nav {
            background-color: #003f6b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #004f84;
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
        }

        /* Contenedor Principal */
        .contenedor-gestion {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: #003f6b;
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
        }
        
        /* Mensajes de feedback */
        .feedback-message {
            padding: 10px;
            margin: 10px auto;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            max-width: 90%;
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
        
        /* Media Queries para Responsividad */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                min-height: auto;
            }
            .logo-img {
                position: static;
                height: 80px;
                margin-bottom: 10px;
            }
            .header-text {
                padding-left: 0;
            }
            .contenedor-gestion {
                margin: 20px 10px;
                padding: 20px;
            }
            .search-filter-container {
                flex-direction: column;
                gap: 10px;
            }
            .nav-left, .nav-right, nav {
                flex-direction: column;
                align-items: stretch;
            }
            .nav-right h1 {
                text-align: center;
                padding: 10px 0;
            }
            .formulario-solicitud, .edit-form {
                padding: 15px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .campo-formulario {
                flex-direction: column;
                align-items: flex-start;
            }
            .campo-formulario label {
                text-align: left;
                flex-basis: auto;
            }
            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
            .formulario-solicitud button {
                width: 100%;
                max-width: none;
            }
            
            /* Ocultar columnas menos importantes en tablas pequeñas */
            table thead tr th:nth-child(1), 
            table tbody tr td:nth-child(1) {
                /* Código Turno */
                display: none;
            }
        }
    </style>
</head>
<body>

    <header>
        <img src="../img/vitalis.png" class="logo-img" alt="Logo Vitalis">
        <div class="header-text">
            <h1>Clínica Vitalis</h1>
            <p>Cuidando tu salud con excelencia y compromiso</p>
        </div>
    </header>

    <nav>
        <div class="nav-left">
            <a href="../menu_paciente.php">Inicio</a>
            <a href="nosotros.html">Nosotros</a>
            <a href="paciente_servicios.php">Servicios</a>
            <a href="paciente_turnos.php">Mis Turnos</a>
            <a href="contato.html">Contacto</a>
            <a href="help.html">Soporte Guía</a>
        </div>
        <div class="nav-right">
            <h1>Bienvenido, <?php echo htmlspecialchars($usuario_nombre); ?></h1>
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

    <footer>
        <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
    </footer>

</body>
</html>