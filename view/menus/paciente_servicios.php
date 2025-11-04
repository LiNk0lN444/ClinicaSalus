<?php
session_start();

// Asegúrate de que el usuario esté logueado como paciente para acceder a esta página
// if (!isset($_SESSION['cod_usu']) || $_SESSION['cod_rol'] != /* ID del rol de Paciente */) {
//     header("Location: ../../index.php"); // Redirigir si no está logueado o no es paciente
//     exit();
// }

require_once "../../model/gestion.servicios.php"; // Incluye el modelo de servicios
// Removed require for non-existent funcion.php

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
    <title>Nuestras Especialidades - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            transition: all 0.3s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #003f6b;
            background: linear-gradient(to bottom, #e0f2ff, #b3d9ff);
            background-image: url("../img/clinica_salus.2.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @keyframes slideInFromTop {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes scaleIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @keyframes bounceIn {
            from { transform: scale(0.8); opacity: 0; }
            50% { transform: scale(1.05); opacity: 1; }
            to { transform: scale(1); opacity: 1; }
        }

        @keyframes glow {
            from { box-shadow: 0 0 10px rgba(0,119,182,0.3); }
            to { box-shadow: 0 0 20px rgba(0,119,182,0.6), 0 0 30px rgba(0,119,182,0.2); }
        }

        header {
            background: linear-gradient(135deg, #005b96, #007bff);
            color: white;
            padding: 40px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: slideInFromTop 1s ease-out;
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

        header img {
            position: absolute;
            top: 20px;
            left: 20px;
            height: 80px;
            animation: bounceIn 1.5s ease;
            transition: transform 0.3s ease;
        }

        header img:hover {
            transform: scale(1.1);
        }

        .header-content {
            padding-left: 120px;
            padding-top: 10px;
        }

        header h1 {
            font-size: 36px;
            margin: 0;
            background: linear-gradient(45deg, #ffffff, #e0f2ff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        header p {
            margin: 0;
            opacity: 0.9;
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
        }

        nav a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            position: relative;
        }

        nav a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: width 0.3s ease, left 0.3s ease;
        }

        nav a:hover::after {
            width: 100%;
            left: 0;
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
            animation: fadeIn 2s ease;
        }

        .main-content {
            flex-grow: 1;
            padding: 20px;
            animation: fadeIn 1.5s ease-in 0.5s both;
        }

        .contenedor {
            padding: 40px 20px;
            max-width: 1100px;
            margin: 30px auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            animation: scaleIn 1s ease-out;
        }

        .contenedor:hover {
            transform: translateY(-2px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            background: linear-gradient(45deg, #007bff, #0056b3);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 30px;
            font-size: 2.5em;
            padding-bottom: 10px;
            animation: slideInFromTop 1s ease-out;
            position: relative;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(45deg, #007bff, #0056b3);
            transition: width 0.5s ease, left 0.5s ease;
        }

        .contenedor:hover h2::after {
            width: 200px;
            left: calc(50% - 100px);
        }

        .servicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 10px;
        }

        .servicio-item {
            background: linear-gradient(135deg, #e0f2ff, #b3d9ff);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            text-align: center;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.8s ease both;
        }

        .servicio-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 4px;
            background: linear-gradient(45deg, #007bff, #0056b3);
            transition: left 0.4s ease;
        }

        .servicio-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            animation: glow 1.5s ease-in-out infinite alternate;
        }

        .servicio-item:hover::before {
            left: 0;
        }

        .servicio-item h3 {
            background: linear-gradient(45deg, #0077b6, #0056b3);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .servicio-item .descripcion {
            font-style: italic;
            color: #555;
            margin-bottom: 15px;
            min-height: 50px;
            flex-grow: 1;
            line-height: 1.6;
        }

        .servicio-item .modalidad {
            font-weight: bold;
            color: #005b96;
            margin-top: auto;
            padding: 10px;
            background: rgba(0,119,182,0.1);
            border-radius: 8px;
            font-size: 0.9rem;
        }

        @keyframes staggeredFade {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .servicio-item:nth-child(1) { animation-delay: 0.1s; }
        .servicio-item:nth-child(2) { animation-delay: 0.2s; }
        .servicio-item:nth-child(3) { animation-delay: 0.3s; }
        .servicio-item:nth-child(4) { animation-delay: 0.4s; }
        .servicio-item:nth-child(5) { animation-delay: 0.5s; }
        .servicio-item:nth-child(6) { animation-delay: 0.6s; }

        footer {
            background: linear-gradient(135deg, #003f6b, #005b96);
            color: white;
            text-align: center;
            padding: 30px;
            animation: fadeIn 2s ease-in;
        }

        footer:hover {
            transform: scale(1.005);
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                min-height: auto;
                padding: 20px;
            }
            header img {
                position: static;
                height: 60px;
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
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header>
        <img src="../img/clinica_salus.png" alt="Logo de Clínica Salus">
        <div class="header-content">
            <h1>Clínica Salus</h1>
            <p>Cuidando tu salud con excelencia y compromiso</p>
        </div>
    </header>

    <nav>
        <div class="nav-left">
            <a href="../menu_paciente.php">Inicio</a>
            <a href="nosotros.html">Nosotros</a>
            <a href="paciente_servicios.php">Servicios</a>
            
            <a href="contato.html">Contacto</a>
        </div>
        <div class="nav-right">
            <h1>Bienvenido, <?php echo $usuario_nombre; ?></h1>
        </div>
    </nav>

    <div class="main-content">
        <div class="contenedor">
            <h2>🩺 Especialidades Médicas Completas</h2>

            <div style="background: linear-gradient(45deg, #e3f2fd, #f0f8ff); padding: 30px; border-radius: 15px; margin-bottom: 40px; border-left: 4px solid #005b96;">
                <h3 style="color: #005b96; margin-bottom: 15px;"><strong>🏥 Nuestra Misión en Servicios Médicos</strong></h3>
                <p style="margin-bottom: 15px;">En Clínica Salus, contamos con más de 25 años de experiencia ofreciendo servicios médicos integrales respaldados por tecnología de vanguardia y un equipo médico altamente calificado. Cada especialidad está diseñada para proporcionar diagnóstico preciso, tratamientos efectivos y seguimiento personalizado.</p>
                <p style="font-size: 18px; color: #0077b6; font-weight: bold;">✨ Más de 50.000 pacientes atendidos con satisfacción garantizada</p>
            </div>

            <div style="margin-bottom: 40px;">
                <h3 style="background: linear-gradient(45deg, #007bff, #0056b3); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 25px; text-align: center; font-size: 2em;">Nuestras Especialidades Principales</h3>
            </div>

            <?php if (!empty($servicios)): ?>
                <div class="servicios-grid">
                    <?php foreach ($servicios as $servicio): ?>
                        <div class="servicio-item">
                            <h3><?php echo htmlspecialchars($servicio['nom_ser']); ?></h3>
                            <p class="descripcion"><?php echo htmlspecialchars($servicio['des_ser'] ?? 'Atención especializada con equipos de última generación y médicos certificados.'); ?></p>
                            <p class="modalidad">**<?php echo htmlspecialchars($servicio['mod_ser'] ?? 'Presencial/Virtual'); ?>**</p>
                        </div>
                    <?php endforeach; ?>

                    <!-- Servicios Adicionales Estáticos -->
                    <div class="servicio-item">
                        <h3>🏥 Medicina General y Familiar</h3>
                        <p class="descripcion">Atención primaria integral para toda la familia. Consultas preventivas, manejo de enfermedades crónicas, vacunación y chequeos rutinarios con enfoque en bienestar general.</p>
                        <p class="modalidad">Consulta: 30 min | Urgencias 24/7</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🧒 Pediatría Especializada</h3>
                        <p class="descripcion">Cuidado completo de niños desde nacimiento hasta adolescencia. Control de crecimiento, vacunación completa, consultas pediátricas y atención especializada en endocrinología infantil.</p>
                        <p class="modalidad">Pediatras certificados | Guardería móvil</p>
                    </div>

                    <div class="servicio-item">
                        <h3>❤️ Cardiología Avanzada</h3>
                        <p class="descripcion">Diagnóstico y tratamiento de enfermedades cardiovasculares. Ecocardiogramas, Holter, pruebas de esfuerzo y manejo de hipertensión con equipos digitales de última generación.</p>
                        <p class="modalidad">Cardiólogos especializados | UCI coronaria</p>
                    </div>

                    <div class="servicio-item">
                        <h3>👩 Ginecología Integral</h3>
                        <p class="descripcion">Atención completa de la salud femenina. Control prenatal, planificación familiar, patología mamaria, menopausia y atención ginecológica especializada con enfoque en prevención.</p>
                        <p class="modalidad">Consultas individualizadas | Ultrasonidos 4D</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🦷 Odontología Preventiva</h3>
                        <p class="descripcion">Cuidado dental integral con enfoque preventivo. Ortodoncia invisible, implantes, estética dental y tratamientos especializados en periodoncia y endodoncia.</p>
                        <p class="modalidad">Sede odontológica completa | Sedación consciente</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🧠 Neurología y Neurocirugía</h3>
                        <p class="descripcion">Diagnóstico y tratamiento de enfermedades neurológicas. Resonancias magnéticas, estudios electroencefalográficos y tratamientos especializados para migrañas, Parkinson y epilepsia.</p>
                        <p class="modalidad">Neurológos certificados | Centro de rehabilitación</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🫁 Neumología y Alergias</h3>
                        <p class="descripcion">Especialidad en enfermedades respiratorias y tratamientos de alergias. Pruebas funcionales respiratorias, tratamiento de Asma y EPOC, y control de enfermedades infecciosas.</p>
                        <p class="modalidad">Neumonólogo certificado | Broncoscopías</p>
                    </div>

                    <div class="servicio-item">
                        <h3>💊 Nutrición y Dietética</h3>
                        <p class="descripcion">Asesoramiento nutricional personalizado. Planes alimenticios para control de diabetes, obesidad, hipertensión y alimentación saludable con nutricionistas especializados.</p>
                        <p class="modalidad">Consultas individuales | Grupos educativos</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🫀 Unidad de Cuidados Intensivos</h3>
                        <p class="descripcion">Atención crítica 24/7 con equipos de ventilación mecánica, monitoreo cardíaco continuo y personal especializado en cuidados intensivos y emergencias médicas.</p>
                        <p class="modalidad">24/7 con UCI neonatal incluida</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🔬 Laboratorio Clínico Avanzado</h3>
                        <p class="descripcion">Análisis clínicos de vanguardia con resultados en línea. Perfiles metabólicos, hormonales, infecciosos y toxicológicos procesados en 2 horas promedio.</p>
                        <p class="modalidad">Resultados digitales | Home delivery</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🩻 Imagenología Integral</h3>
                        <p class="descripcion">Estudios de diagnóstico por imagen completos. Resonancias, tomografías, mamografías digitales, ecografías Doppler y rayos X digitales con tecnología de última generación.</p>
                        <p class="modalidad">Equipo de 256 cortes | Reportes IA asistidos</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🏥 Cirugía Ambulatoria</h3>
                        <p class="descripcion">Procedimientos quirúrgicos sin internación. Cirugías endoscópicas, laparoscópicas y cirugía plástica reconstructiva con recuperación exprés en 24-48 horas.</p>
                        <p class="modalidad">Cirujanos certificados | CTO autorizado</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🩹 Dermatología y Estética</h3>
                        <p class="descripcion">Tratamiento de enfermedades dermatológicas y procedimientos estéticos. Láser para acné, rejuvenecimiento facial, tratamiento de manchas y patología oncológica cutánea.</p>
                        <p class="modalidad">Dermatólogos certificados | Cosmetología avanzada</p>
                    </div>
                </div>
            <?php else: ?>
                <div style="background: #ffeaa7; padding: 20px; border-radius: 10px; margin: 20px 0; border-left: 4px solid #d63031;">
                    <p style="color: #d63031; margin: 0; font-weight: bold;">⚠️ Información en tiempo real no disponible</p>
                    <p style="margin: 5px 0 0 0;">Estamos actualizando nuestros servicios. Mientras tanto, conoce nuestras especialidades principales:</p>
                </div>

                <!-- Servicios Estáticos cuando BD no funciona -->
                <div class="servicios-grid">
                    <div class="servicio-item">
                        <h3>🏥 Medicina General y Familiar</h3>
                        <p class="descripcion">Atención primaria integral con más de 25 años de experiencia familiar. Consultas preventivas, manejo de enfermedades crónicas y cuidado personalizado para toda la familia.</p>
                        <p class="modalidad">24/7 disponible | Dr. Carlos Martínez</p>
                    </div>

                    <div class="servicio-item">
                        <h3>🧒 Pediatría Especializada</h3>
                        <p class="descripcion">Cuidado completo infantil con pediatras certificados. Control de crecimiento, vacunación SUI completa y atención especializada para el desarrollo saludable de los niños.</p>
                        <p class="modalidad">Dra. María González | Consultas virtuales</p>
                    </div>

                    <div class="servicio-item">
                        <h3>❤️ Cardiología Avanzada</h3>
                        <p class="descripcion">Diagnóstico cardiovascular completo con equipos digitales. Ecocardiogramas 4D, Holter de 24h y tratamientos modernos para enfermedades del corazón.</p>
                        <p class="modalidad">Dr. Roberto Sánchez | UCI coronaria 24/7</p>
                    </div>

                    <div class="servicio-item">
                        <h3>👩 Ginecología Integral</h3>
                        <p class="descripcion">Atención especializada en salud femenina. Control prenatal avanzado, planificación familiar y tratamientos ginecológicos con tecnología de vanguardia.</p>
                        <p class="modalidad">Dra. Ana López | Ultrasonidos especializados</p>
                    </div>
                </div>
            <?php endif; ?>

            <div style="background: linear-gradient(45deg, #fff3e0, #fce4ec); padding: 30px; border-radius: 15px; margin-top: 40px; border: 2px solid #ffb74d;">
                <h3 style="color: #e65100; margin-bottom: 15px;"><strong>💡 ¿Necesitas más información?</strong></h3>
                <p style="margin-bottom: 20px;">Nuestros especialistas están a tu disposición para explicarte detalladamente sobre cualquier servicio. Todas nuestras especialidades incluyen facilidades de pago, seguros médicos y seguimiento gratuito post-consulta.</p>
                <div style="display: flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
                    <a href="contato.html" style="background: #ffb74d; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold;">📞 Solicitar Información</a>
                    <a href="nosotros.html" style="background: #4caf50; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold;">ℹ️ Conoce Nuestro Equipo</a>
                    <a href="../menu_paciente.php" style="background: #005b96; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold;">🏠 Agendar Cita</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
