<?php
session_start();

// Asegúrate de que el usuario esté logueado como paciente para acceder a esta página
// if (!isset($_SESSION['cod_usu']) || $_SESSION['cod_rol'] != /* ID del rol de Paciente */) {
//     header("Location: ../../index.php"); // Redirigir si no está logueado o no es paciente
//     exit();
// }

require_once "../../model/gestion.servicios.php"; // Incluye el modelo de servicios
require_once "../../controller/funcion.php"; // Incluye tu archivo de conexión a la BD

// Intenta listar los servicios; en caso de fallo, se inicializa como array vacío.
try {
    $servicios = Servicio::listar(); 
} catch (Exception $e) {
    // Manejo de error si la conexión o la consulta fallan
    $servicios = [];
    // Opcional: registrar el error y mostrar un mensaje amigable al usuario
    // echo "Error al cargar servicios: " . $e->getMessage();
}

$usuario_nombre = htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Invitado');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nuestras Especialidades - Clínica Vitalis</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        /* BASE Y ESTRUCTURA */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            color: #003f6b;
            background-image: url("../img/clinica.webp");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column; /* Para implementar el Sticky Footer */
        }

        /* HEADER */
        header {
            background-color: #005b96;
            color: white;
            padding: 20px 40px; /* Ajuste para espacio */
            text-align: center;
            position: relative;
            min-height: 140px;
        }

        .header-content {
             /* Alinea el texto a la derecha del logo */
            padding-left: 150px; 
            padding-top: 25px;
        }

        header img {
            position: absolute;
            top: 10px;
            left: 10px;
            height: 120px; /* Tamaño ajustado para ser más estándar */
        }

        header h1 {
            font-size: 32px;
            margin: 0;
        }

        header p {
            margin: 0;
            opacity: 0.9;
        }


        /* NAVEGACIÓN */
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

        .nav-left {
            display: flex;
            align-items: center;
        }

        .nav-right h1 {
            color: #f4f4f4;
            margin: 0;
            font-size: 1.1rem;
            padding-right: 10px;
        }


        /* CONTENIDO PRINCIPAL Y GRID */
        .main-content {
            flex-grow: 1; /* Ocupa el espacio restante antes del footer */
            padding: 20px;
        }

        .contenedor {
            padding: 40px 20px;
            max-width: 1100px;
            margin: 30px auto;
            background: rgba(255, 255, 255, 0.95); /* Semi-transparente para mejor legibilidad */
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #005b96;
            margin-bottom: 30px;
            font-size: 2.2em;
            border-bottom: 2px solid #e0f2ff;
            padding-bottom: 10px;
        }

        .servicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 10px;
        }

        .servicio-item {
            background-color: #e0f2ff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s;
            text-align: center;
            display: flex;
            flex-direction: column;
        }

        .servicio-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }

        .servicio-item h3 {
            color: #0077b6;
            margin-bottom: 10px;
            font-size: 1.5rem;
        }

        .servicio-item .descripcion {
            font-style: italic;
            color: #666;
            margin-bottom: 15px;
            min-height: 40px; 
            flex-grow: 1; /* Permite que la descripción empuje la modalidad */
        }
        
        .servicio-item .modalidad {
            font-weight: bold;
            color: #005b96;
            margin-top: auto; /* Asegura que se pegue al fondo si la descripción es corta */
        }
        
        /* FOOTER */
        footer {
            background-color: #003f6b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: auto; /* Empuja el footer al final */
        }
        
        /* MEDIA QUERIES */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                min-height: auto;
                padding: 10px 20px;
            }
            header img {
                position: static;
                height: 80px;
                margin-bottom: 10px;
            }
            .header-content {
                padding-left: 0;
                padding-top: 0;
            }
            header h1 {
                font-size: 24px;
                text-align: center;
            }
            nav {
                flex-direction: column;
                padding: 0;
            }
            .nav-left, .nav-right {
                flex-direction: column;
                width: 100%;
            }
            nav a {
                padding: 10px 15px;
            }
            .nav-right h1 {
                padding: 10px 0;
            }
            .contenedor {
                margin: 20px 10px;
                padding: 20px 15px;
            }
            .servicios-grid {
                grid-template-columns: 1fr; /* Una sola columna en móvil */
            }
        }
    </style>
</head>
<body>

    <header>
        <img src="../img/vitalis.png" alt="Logo Vitalis">
        <div class="header-content">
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
            <h1>Bienvenido, <?php echo $usuario_nombre; ?></h1>
        </div>
    </nav>
    
    <div class="main-content">
        <div class="contenedor">
            <h2>Especialidades y Servicios de Salud</h2>

            <?php if (!empty($servicios)): ?>
                <div class="servicios-grid">
                    <?php foreach ($servicios as $servicio): ?>
                        <div class="servicio-item">
                            <h3><?php echo htmlspecialchars($servicio['nom_ser']); ?></h3>
                            <p class="descripcion"><?php echo htmlspecialchars($servicio['des_ser'] ?? 'Sin descripción disponible.'); ?></p>
                            <p class="modalidad">Modalidad: **<?php echo htmlspecialchars($servicio['mod_ser'] ?? 'No especificada'); ?>**</p>
                            </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; font-size: 1.3em; color: #a93226; font-weight: 600;">⚠️ Lo sentimos, actualmente no hay servicios registrados o hubo un problema al cargarlos.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
    </footer>

</body>
</html>