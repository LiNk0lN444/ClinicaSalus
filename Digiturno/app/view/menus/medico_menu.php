<?php
// medico_menu.php
session_start();

// --- 1. Control de Acceso y Seguridad ---
if (!isset($_SESSION['cod_usu']) || $_SESSION['rol'] !== 'medico') {
    // Redirigir si no está logueado o no es médico (ajustar la lógica de rol si es diferente)
    header("Location: ../login.php?error=acceso_denegado");
    exit();
}

require_once '../../controller/MedicoController.php';

// Inicializar el controlador y obtener los datos (Simulación, asume que MedicoController hace esto)
$medicoController = new MedicoController();
$medico_id = $_SESSION['cod_usu']; 

// Estas variables deben ser definidas por el MedicoController.php
// Se les asigna un valor por defecto para evitar errores si el controlador aún no las define.
$proximaCita = $proximaCita ?? null; 
$totalCitasHoy = $totalCitasHoy ?? 0;
$todosLosTurnos = $todosLosTurnos ?? [];
$usuario_nombre = htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Médico');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel del Médico - Clínica Vitalis</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS Variables */
        :root {
            --color-primary: #005b96;      /* Azul principal */
            --color-secondary: #003f6b;    /* Azul oscuro para navegación/texto */
            --color-accent-hover: #004f84; /* Azul oscuro para hover */
            --color-light-bg: #dbf0ffff;   /* Fondo de los cards (similar al original) */
            --color-text-card: #0077b6;    /* Título de los cards */
        }
        
        /* Global and Structure */
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            color: var(--color-secondary);
            background-color: #f4f4f4;
            background-image: url("../img/clinica.webp"); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column; /* Sticky Footer Layout */
        }

        /* Header Layout (Flexbox for robustness) */
        header {
            background-color: var(--color-primary);
            color: white;
            padding: 20px 40px;
            min-height: 140px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-img {
            height: 120px;
        }

        .header-text {
            flex-grow: 1;
            text-align: center;
        }

        header h1 {
            margin: 0 0 10px;
            font-size: 32px;
        }
        
        /* Navigation */
        nav {
            background-color: var(--color-secondary);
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
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: var(--color-accent-hover);
        }
        
        .nav-right h1 {
            color: white;
            font-size: 1rem;
            margin: 0;
            padding: 0 10px;
            font-weight: normal;
        }

        /* Main Content Wrapper */
        .main-wrapper {
            flex-grow: 1; /* Pushes footer down */
            padding: 30px 20px;
            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: flex-start; /* Align content to the top */
        }

        /* Dashboard Container (centralized) */
        .contenedor {
            max-width: 1200px;
            width: 100%;
            margin: 0; /* Remove old margin centering */
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }

        /* Card Styles (Applying custom colors to Tailwind) */
        .info-card {
             /* Custom light blue background */
            background-color: var(--color-light-bg); 
        }
        
        .info-card h3 {
            color: var(--color-text-card);
        }
        
        /* Table Header Color */
        .table-header-text {
            color: var(--color-text-card);
        }

        /* Footer */
        footer {
            background-color: var(--color-secondary);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: auto; /* Pushes the footer to the bottom */
        }

        /* Media Queries for Responsiveness */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                min-height: auto;
                padding: 15px 20px;
            }
            .logo-img {
                height: 80px;
            }
            .nav-left, .nav-right {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
            }
            nav {
                flex-direction: column;
            }
            nav a {
                padding: 10px 15px;
            }
            .main-wrapper {
                padding: 20px 10px;
            }
            .contenedor {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <img src="../img/vitalis.png" class="logo-img" alt="Logo Clínica Vitalis">
        <div class="header-text">
            <h1><strong>Clínica Vitalis</strong></h1>
            <p>Cuidando tu salud con excelencia y compromiso</p>
        </div>
    </header>

    <nav>
        <div class="nav-left">
            <a href="../../controller/cerrar_sesion.php">Cerrar Sesión</a>
            <a href="#">Inicio</a>
            <a href="#">Mis Citas</a>
            <a href="#">Pacientes</a>
            <a href="#">Configuración</a>
        </div>
        <div class="nav-right">
            <h1>Bienvenido, <?php echo $usuario_nombre; ?> (Médico)</h1>
        </div>
    </nav>
    
    <div class="main-wrapper">
        <div class="contenedor">
            <main class="flex-1">
                <h2 class="text-3xl font-bold mb-8" style="color: var(--color-secondary);">Panel de Control</h2>

                <h2 class="text-2xl font-bold mb-5" style="color: var(--color-secondary);">Resumen de Citas</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                    
                    <div class="info-card rounded-xl shadow-xl p-6 transform hover:scale-[1.02] transition-transform duration-300">
                        <h3 class="text-xl font-bold mb-3">Cita Próxima</h3>
                        <?php if ($proximaCita): ?>
                            <p class="mb-1"><span class="font-semibold">Paciente:</span> <?php echo htmlspecialchars($proximaCita->nombre_paciente . ' ' . $proximaCita->apellido_paciente); ?></p>
                            <p class="mb-1"><span class="font-semibold">Servicio:</span> <?php echo htmlspecialchars($proximaCita->nombre_servicio); ?></p>
                            <p class="mb-1"><span class="font-semibold">Hora:</span> <?php echo htmlspecialchars(date('h:i A', strtotime($proximaCita->hora_tur))); ?></p>
                            <p class="mb-1"><span class="font-semibold">Fecha:</span> <?php echo htmlspecialchars(date('d/m/Y', strtotime($proximaCita->fecha_tur))); ?></p>
                        <?php else: ?>
                            <p class="text-gray-600">No hay citas próximas programadas.</p>
                        <?php endif; ?>
                    </div>

                    <div class="info-card rounded-xl shadow-xl p-6 flex flex-col items-center justify-center transform hover:scale-[1.02] transition-transform duration-300">
                        <h3 class="text-xl font-bold mb-3">Total de Citas Hoy</h3>
                        <p class="text-5xl font-extrabold text-gray-800"><?php echo htmlspecialchars($totalCitasHoy); ?></p>
                    </div>

                    <div class="info-card rounded-xl shadow-xl p-6 flex flex-col items-center justify-center transform hover:scale-[1.02] transition-transform duration-300">
                        <h3 class="text-xl font-bold mb-3">Pacientes Nuevos (hoy)</h3>
                        <p class="text-5xl font-extrabold text-gray-800">0</p>
                        <p class="text-sm text-gray-500 mt-2">(Requiere lógica de BD)</p>
                    </div>
                </div>

                <h2 class="text-2xl font-bold mb-5" style="color: var(--color-secondary);">Todos Mis Turnos</h2>

                <div class="info-card rounded-xl shadow-xl p-6 overflow-x-auto">
                    <?php if (!empty($todosLosTurnos)): ?>
                        <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold uppercase tracking-wider rounded-tl-xl table-header-text">
                                        Código Turno
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold uppercase tracking-wider table-header-text">
                                        Paciente
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold uppercase tracking-wider table-header-text">
                                        Servicio
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold uppercase tracking-wider table-header-text">
                                        Fecha
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold uppercase tracking-wider rounded-tr-xl table-header-text">
                                        Hora
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($todosLosTurnos as $turno): ?>
                                    <tr class="hover:bg-white transition duration-150">
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($turno->cod_tur); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($turno->nombre_paciente . ' ' . $turno->apellido_paciente); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($turno->nombre_servicio); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(date('d/m/Y', strtotime($turno->fecha_tur))); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(date('h:i A', strtotime($turno->hora_tur))); ?></p>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-gray-600 text-center py-4">No tienes turnos programados.</p>
                    <?php endif; ?>
                </div>

            </main>
        </div>
    </div>
    
    <footer>
        <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
    </footer>

</body>
</html>