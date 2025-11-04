<?php
// Start session to check login status
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['cod_usu']) && isset($_SESSION['usuario_rol']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clínica Salus - Inicio</title>
    <link rel="shortcut icon" type="image/x-icon" href="img/hospital_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            --gradient-primary: linear-gradient(135deg, #005b96 0%, #003f6b 100%);
            --gradient-hero: linear-gradient(135deg, rgba(0,91,150,0.9) 0%, rgba(0,63,107,0.9) 100%);
            --shadow-sm: 0 2px 10px rgba(0,0,0,0.1);
            --shadow-md: 0 5px 20px rgba(0,0,0,0.15);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.2);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Base and Structure */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--color-text);
            background: var(--color-light);
            overflow-x: hidden;
        }

        /* Animated Background */
        .hero-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("img/hospital_salus.png");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            z-index: -2;
        }

        .hero-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0,91,150,0.3) 0%, rgba(0,63,107,0.5) 100%);
            z-index: -1;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 0;
            transition: var(--transition);
            animation: slideDown 0.6s ease-out;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .logo-img {
            height: 60px;
            width: auto;
            transition: var(--transition);
            animation: fadeInScale 0.8s ease-out;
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

        /* Navigation */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            position: fixed;
            top: 90px;
            left: 0;
            right: 0;
            z-index: 999;
            padding: 0.5rem 0;
            animation: slideDown 0.8s ease-out 0.2s both;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left, .nav-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
        }

        nav a:hover::before {
            left: 0;
        }

        .nav-right a {
            background: var(--gradient-primary);
            color: var(--color-white);
        }

        .nav-right a:hover {
            box-shadow: var(--shadow-md);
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 120px 2rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 800px;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            color: var(--color-white);
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .hero h2 {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            font-weight: 400;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--color-white);
            color: var(--color-primary);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background: transparent;
            color: var(--color-white);
            border-color: var(--color-white);
        }

        .btn-secondary:hover {
            background: var(--color-white);
            color: var(--color-primary);
            transform: translateY(-3px);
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
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 40px;
            height: 40px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        /* Services Section */
        .services-section {
            padding: 5rem 2rem;
            background: var(--color-white);
            position: relative;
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
            margin-top: 3rem;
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
            padding: 3rem 2rem 1.5rem;
            text-align: center;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-social {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            text-decoration: none;
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--color-white);
            color: var(--color-primary);
            transform: translateY(-3px);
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

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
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
            .header-container {
                padding: 0 1rem;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .nav-container {
                position: fixed;
                top: 90px;
                left: 0;
                right: 0;
                background: var(--color-white);
                box-shadow: var(--shadow-lg);
                flex-direction: column;
                padding: 2rem;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                max-height: calc(100vh - 90px);
                overflow-y: auto;
            }

            .nav-container.active {
                transform: translateX(0);
            }

            .nav-left, .nav-right {
                flex-direction: column;
                width: 100%;
                gap: 0.5rem;
            }

            nav a {
                width: 100%;
                text-align: center;
                padding: 1rem;
            }

            .hero {
                padding: 100px 1rem 2rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .service-card {
                padding: 2rem;
            }
        }

        @media (max-width: 480px) {
            .logo-img {
                height: 50px;
            }

            .header-text h1 {
                font-size: 1.5rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero h2 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="hero-background"></div>
    <div class="hero-overlay"></div>

    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo-container">
                <img src="img/clinica_salus.png" class="logo-img" alt="Logo Clínica Salus">
                <div class="header-text">
                    <h1>Clínica Salus</h1>
                    <p>Optimizando tu tiempo y cuidando de ti</p>
                </div>
            </div>
            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>
    
    <!-- Navigation -->
    <nav>
        <div class="nav-container" id="navContainer">
            <div class="nav-left">
                <a href="index.php">Inicio</a>
                <a href="menus/nosotros.html">Nosotros</a>
                <a href="menus/paciente_servicios.php">Servicios</a>
                
            </div>
            <div class="nav-right">
                <a href="login.php">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        <div class="hero-content">
            <h1>Atención total el horario completo</h1>
            <h2>Tu integridad y tiempo son de nuestro interés y nuestra prioridad</h2>
            <div class="cta-buttons">
                <a href="<?php echo isLoggedIn() ? 'menus/paciente_turnos.php' : 'login.php'; ?>" class="btn btn-primary">
                    <i class="fas fa-calendar-check"></i>
                    Agendar Cita
                </a>
                <a href="menus/paciente_servicios.php" class="btn btn-secondary">
                    <i class="fas fa-heartbeat"></i>
                    Ver Servicios
                </a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="services-container">
            <div class="section-header">
                <h2>Servicios Destacados</h2>
                <p>Ofrecemos atención médica integral con la más alta calidad y tecnología</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-ambulance"></i>
                    </div>
                    <h3>Emergencias</h3>
                    <p>Atención inmediata con profesionales altamente capacitados para tu completa confianza y seguridad.</p>
                    <a href="<?php echo isLoggedIn() ? '#' : 'login.php'; ?>" class="service-link">
                        Más información <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Consulta Externa</h3>
                    <p>Especialistas en múltiples áreas de la salud con enfoque personalizado y tratamiento integral.</p>
                    <a href="<?php echo isLoggedIn() ? '#' : 'login.php'; ?>" class="service-link">
                        Más información <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h3>Laboratorio</h3>
                    <p>Pruebas clínicas avanzadas con resultados rápidos y precisos para un diagnóstico efectivo.</p>
                    <a href="<?php echo isLoggedIn() ? '#' : 'login.php'; ?>" class="service-link">
                        Más información <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-social">
                <a href="#" class="social-link">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
            <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const navContainer = document.getElementById('navContainer');
            navContainer.classList.toggle('active');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navContainer = document.getElementById('navContainer');
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && 
                !navContainer.contains(event.target) && 
                !mobileToggle.contains(event.target) &&
                navContainer.classList.contains('active')) {
                navContainer.classList.remove('active');
            }
        });

        // Header scroll effect
        let lastScroll = 0;
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            const nav = document.querySelector('nav');
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.backdropFilter = 'blur(25px)';
                nav.style.background = 'rgba(255, 255, 255, 0.98)';
                nav.style.backdropFilter = 'blur(25px)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.backdropFilter = 'blur(20px)';
                nav.style.background = 'rgba(255, 255, 255, 0.95)';
                nav.style.backdropFilter = 'blur(20px)';
            }
            
            lastScroll = currentScroll;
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
        document.querySelectorAll('.service-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
