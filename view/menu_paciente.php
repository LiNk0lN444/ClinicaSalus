<?php
// menu_paciente.php
session_start();
require_once "auth_check.php";

// Verificar que el usuario tenga acceso a esta página
requireRole([2]); // Solo Pacientes

// Obtener información del usuario actual
$usuario = getCurrentUser();
$usuario_nombre = $usuario['name'];
$rol_nombre = $usuario['role_name'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menú Principal - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Variables */
        :root {
            --color-primary: #005b96;
            --color-secondary: #003f6b;
            --color-accent: #007acc;
            --color-accent-hover: #004f84;
            --color-light: #f8f9fa;
            --color-white: #ffffff;
            --color-text: #2c3e50;
            --color-text-light: #6c757d;
            --color-success: #28a745;
            --gradient-primary: linear-gradient(135deg, #005b96 0%, #003f6b 100%);
            --gradient-warm: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);
            --shadow-sm: 0 2px 10px rgba(0,0,0,0.1);
            --shadow-md: 0 5px 20px rgba(0,0,0,0.15);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.2);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient-warm);
            background-image: url("img/hospital_salus.png");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--color-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            z-index: -1;
        }

        /* Header */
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

        .logo-content {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .logo-img {
            height: 60px;
            width: auto;
            transition: var(--transition);
        }

        .logo-img:hover {
            transform: scale(1.05);
        }

        .header-text h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-primary);
            margin: 0;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-text p {
            margin: 0.25rem 0 0 0;
            color: var(--color-text-light);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(0, 91, 150, 0.1);
            padding: 0.75rem 1.25rem;
            border-radius: 25px;
            border: 2px solid transparent;
            backdrop-filter: blur(10px);
        }

        .user-info:hover {
            border-color: var(--color-primary);
        }

        .user-info i {
            font-size: 1.2rem;
            color: var(--color-primary);
        }

        .user-name {
            font-weight: 600;
            font-size: 1rem;
            color: var(--color-primary);
        }

        .user-badge {
            background: var(--gradient-primary);
            color: var(--color-white);
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Navigation */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            position: fixed;
            top: 80px;
            left: 0;
            right: 0;
            z-index: 999;
            padding: 0.75rem 2rem;
            animation: slideDown 0.8s ease-out 0.2s both;
        }

        .nav-links {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: var(--color-text);
            padding: 0.75rem 1.25rem;
            text-decoration: none;
            font-weight: 500;
            border-radius: 25px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            transition: left 0.3s ease;
            z-index: -1;
        }

        nav a:hover {
            color: var(--color-white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        nav a:hover::before {
            left: 0;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--color-primary);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .mobile-menu-toggle:hover {
            background: var(--color-light);
        }

        /* Hero Section */
        .hero {
            padding: 140px 2rem 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            line-height: 1.2;
        }

        .hero p {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            font-weight: 400;
            color: var(--color-text-light);
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
            animation: fadeInUp 1s ease-out 0.8s both;
        }

        .stat-item {
            background: var(--color-white);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-item .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
        }

        .stat-item .stat-label {
            font-size: 0.9rem;
            color: var(--color-text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Floating Elements */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            background: rgba(0, 91, 150, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 70%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 40px;
            height: 40px;
            bottom: 10%;
            left: 80%;
            animation-delay: 4s;
        }

        /* Main Content */
        .services-section {
            padding: 5rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }

        .services-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInUp 1s ease-out;
        }

        .section-header h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 1rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-header p {
            font-size: 1.1rem;
            color: var(--color-text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            animation: fadeInUp 1s ease-out;
        }

        .service-card {
            background: var(--color-white);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: var(--shadow-md);
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out;
        }

        .service-card::before {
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

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--color-white);
            transition: var(--transition);
        }

        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .service-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--color-primary);
            margin-bottom: 1rem;
        }

        .service-card p {
            color: var(--color-text-light);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .service-link {
            color: var(--color-accent);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .service-link:hover {
            gap: 1rem;
        }

        /* Footer */
        footer {
            background: var(--gradient-primary);
            color: var(--color-white);
            padding: 2rem;
            text-align: center;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-widget h4 {
            color: var(--color-white);
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .footer-widget p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-link:hover {
            color: var(--color-white);
        }

        /* Animations */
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

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }

            .logo-content {
                gap: 1rem;
            }

            .nav-links {
                position: fixed;
                top: 80px;
                left: 0;
                right: 0;
                background: var(--color-white);
                box-shadow: var(--shadow-lg);
                flex-direction: column;
                padding: 2rem;
                transform: translateY(-100%);
                transition: transform 0.3s ease;
                max-height: calc(100vh - 80px);
                overflow-y: auto;
            }

            .nav-links.active {
                transform: translateY(0);
            }

            nav a {
                width: 100%;
                text-align: center;
                padding: 1rem;
                margin: 0.25rem 0;
            }

            .hero {
                padding: 100px 1rem 2rem;
            }

            .hero-stats {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .service-card {
                padding: 2rem;
            }

            .footer-widgets {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .user-name {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .header-text h1 {
                font-size: 1.5rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>

    <!-- Header -->
    <header>
        <div class="logo-content">
            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
            <img src="img/clinica_salus.png" class="logo-img" alt="Logo Clínica Salus">
            <div class="header-text">
                <h1>Clínica Salus</h1>
                <p>Cuidamos tu salud con dedicación</p>
            </div>
        </div>
        <div class="user-info">
            <i class="fas fa-user"></i>
            <span class="user-name"><?php echo htmlspecialchars($usuario_nombre); ?></span>
            <span class="user-badge"><?php echo htmlspecialchars($rol_nombre); ?></span>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="nav-links" id="navLinks">
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="menu_paciente.php">Inicio</a>
                <a href="menus/paciente_turnos.php">Mis Citas</a>
                <a href="menus/paciente_servicios.php">Servicios</a>
                <a href="menus/nosotros.html">Nosotros</a>
                <a href="menus/contato.html">Contacto</a>
            </div>
            <a href="../controller/logout.controller.php">
                <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesión
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Tu salud es lo más importante</h1>
            <p>Accede fácilmente a tus citas médicas, historial y servicios desde un solo lugar</p>

            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Atención</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Especialistas</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Años de experiencia</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Pacientes</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="services-container">
            <div class="section-header">
                <h2>Servicios para tu bienestar</h2>
                <p>Descubre todos los servicios médicos que tenemos disponibles para cuidar de tu salud</p>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Mis Citas Médicas</h3>
                    <p>Gestiona tus citas programadas, reprograma turnos y consulta tu historial de visitas médicas fácilmente.</p>
                    <a href="menus/paciente_turnos.php" class="service-link">
                        Ver mis citas <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <h3>Servicios Médicos</h3>
                    <p>Conoce todos nuestros servicios especializados en diferentes áreas de la medicina.</p>
                    <a href="menus/paciente_servicios.php" class="service-link">
                        Explorar servicios <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <h3>Mi Historial Médico</h3>
                    <p>Accede a tu historial clínico completo, resultados de exámenes y tratamientos anteriores.</p>
                    <a href="#" class="service-link">
                        Ver historial <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-ambulance"></i>
                    </div>
                    <h3>Emergencias</h3>
                    <p>Servicio de emergencias disponible 24 horas al día, 7 días a la semana para cualquier urgencia.</p>
                    <a href="#" class="service-link">
                        Llamar emergencia <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-widgets">
                <div class="footer-widget">
                    <h4>Clínica Salus</h4>
                    <p>Comprometidos con tu salud y bienestar desde hace más de 15 años.</p>
                </div>
                <div class="footer-widget">
                    <h4>Enlaces rápidos</h4>
                    <div class="footer-links">
                        <a href="menu_paciente.php" class="footer-link">Inicio</a>
                        <a href="menus/paciente_servicios.php" class="footer-link">Servicios</a>
                        <a href="menus/nosotros.html" class="footer-link">Nosotros</a>
                        <a href="menus/contato.html" class="footer-link">Contacto</a>
                    </div>
                </div>
                <div class="footer-widget">
                    <h4>Atención al paciente</h4>
                    <p>24/7 Servicio de emergencias<br>
                       Llámanos: (+1) 555-0123</p>
                </div>
            </div>
            <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navLinks = document.getElementById('navLinks');
            const mobileToggle = document.querySelector('.mobile-menu-toggle');

            if (window.innerWidth <= 768 &&
                !navLinks.contains(event.target) &&
                !mobileToggle.contains(event.target) &&
                navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation on scroll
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

        // Observe service cards
        document.querySelectorAll('.service-card, .stat-item').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
