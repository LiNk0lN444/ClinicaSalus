<?php
session_start();

if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
}

$cod_med = $_SESSION['cod_usu'];
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Médico';

// Conectar a la base de datos
require_once "../../coneccion/conexion.php";

$conn = conectarBD();

// Obtener datos actuales del médico
$sql_perfil = "
    SELECT
        u.cod_usu,
        u.nom_usu,
        u.ape_usu,
        u.numId_usu,
        u.fechaNa_usu as fech_nac_usu,
        u.gen_usu,
        u.tel_usu,
        u.cor_usu as ema_usu,
        u.fech_reg_usu,
        ti.nom_tiid as tipo_identificacion,
        u.cod_tiid as cod_tipId
    FROM usuario u
    LEFT JOIN tipoidentificacion ti ON u.cod_tiid = ti.cod_tiid
    WHERE u.cod_usu = ? AND u.cod_rol = 3
";

$stmt = $conn->prepare($sql_perfil);
$stmt->bind_param("i", $cod_med);
$stmt->execute();
$result = $stmt->get_result();
$perfil = $result->fetch_assoc();
$stmt->close();

// Verificar si hay datos adicionales opcionales en la sesión
$perfil['telefono_trabajo'] = $_SESSION['telefono_trabajo'] ?? '';
$perfil['email_trabajo'] = $_SESSION['email_trabajo'] ?? '';
$perfil['notas_perfil'] = $_SESSION['notas_perfil'] ?? '';

$conn->close();

// Mostrar mensaje de éxito si se actualizó
$mensaje_exito = isset($_GET['mensaje']) ? $_GET['mensaje'] : null;
$error_actualizar = isset($_GET['error']) ? $_GET['error'] : null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil Profesional - Clínica Salus</title>
    <link rel="shortcut icon" type="image/x-icon" href="../img/clinica_salus.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a2a36 0%, #071c23 100%);
            color: #f4f4f4;
            line-height: 1.6;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, #005b96, #007bff);
            color: white;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        header img {
            height: 60px;
        }

        header h1 {
            flex-grow: 1;
            text-align: center;
        }

        .welcome {
            text-align: center;
            padding: 2rem;
            background: rgba(255,255,255,0.05);
            margin-bottom: 2rem;
        }

        .profile-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            border: 1px solid rgba(0,153,204,0.1);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #28a745, #20c997);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            border: 4px solid rgba(255,255,255,0.2);
        }

        .profile-info h2 {
            font-size: 2rem;
            color: #00ccff;
            margin-bottom: 0.5rem;
        }

        .profile-role {
            color: #ccc;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .profile-stats {
            display: flex;
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #00ffdd;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #ccc;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.3rem;
            color: #00ccff;
            margin-bottom: 1rem;
            border-bottom: 2px solid #00ccff;
            padding-bottom: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-weight: 600;
            color: #f4f4f4;
            font-size: 0.9rem;
        }

        .form-control {
            padding: 0.75rem;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            background: rgba(0,91,150,0.1);
            color: #f4f4f4;
            font-size: 0.95rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #00ccff;
            box-shadow: 0 0 0 2px rgba(0,204,255,0.2);
        }

        .form-control:read-only {
            background: rgba(255,255,255,0.05);
            cursor: not-allowed;
        }

        .readonly-note {
            font-size: 0.8rem;
            color: #888;
            font-style: italic;
        }

        .btn-container {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .btn-primary, .btn-secondary {
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: #28a745;
            color: white;
        }

        .btn-primary:hover {
            background: #218838;
            transform: scale(1.05);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: scale(1.05);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 4px solid;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border-color: #28a745;
            color: #28a745;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            border-color: #dc3545;
            color: #dc3545;
        }

        nav {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        nav a {
            color: #f4f4f4;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            margin: 0 1rem;
            background: rgba(0,91,150,0.2);
        }

        nav a:hover {
            background: #005b96;
        }

        footer {
            background: rgba(0,0,0,0.5);
            color: #ccc;
            text-align: center;
            padding: 1rem;
            margin-top: 4rem;
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-stats {
                justify-content: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .btn-container {
                flex-direction: column;
            }

            .btn-primary, .btn-secondary {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<header>
    <img src="../img/clinica_salus.png" alt="Logo Clínica Salus">
    <h1>Mi Perfil Profesional</h1>
</header>

<nav>
    <a href="../menus/medico_menu.php">← Volver al Menú</a>
</nav>

<div style="padding: 2rem;">
    <div class="welcome">
        <h2>Dr./Dra. <?php echo htmlspecialchars($usuario_nombre); ?></h2>
        <p>Actualiza tu información profesional y de contacto</p>
    </div>

    <?php if ($mensaje_exito): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php echo htmlspecialchars(str_replace('_', ' ', $mensaje_exito)); ?>
    </div>
    <?php endif; ?>

    <?php if ($error_actualizar): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-triangle"></i>
        <?php echo htmlspecialchars(str_replace('_', ' ', $error_actualizar)); ?>
    </div>
    <?php endif; ?>

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($perfil['nom_usu'], 0, 1) . substr($perfil['ape_usu'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($perfil['nom_usu'] . ' ' . $perfil['ape_usu']); ?></h2>
                <div class="profile-role">Médico • Especialista</div>
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo htmlspecialchars($perfil['numId_usu']); ?></div>
                        <div class="stat-label"><?php echo htmlspecialchars($perfil['tipo_identificacion']); ?></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php
                            if ($perfil['fech_nac_usu']) {
                                $fecha_nac = new DateTime($perfil['fech_nac_usu']);
                                $hoy = new DateTime();
                                echo $hoy->diff($fecha_nac)->y;
                            } else {
                                echo '--';
                            }
                        ?></div>
                        <div class="stat-label">Años</div>
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="../../controller/medico_perfil.controller.php">
            <input type="hidden" name="accion" value="actualizar">

            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-id-card"></i> Información Personal
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nom_usu">Nombres</label>
                        <input type="text" id="nom_usu" name="nom_usu" class="form-control" value="<?php echo htmlspecialchars($perfil['nom_usu']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="ape_usu">Apellidos</label>
                        <input type="text" id="ape_usu" name="ape_usu" class="form-control" value="<?php echo htmlspecialchars($perfil['ape_usu']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="numId_usu">Número de Identificación</label>
                        <input type="text" id="numId_usu" name="numId_usu" class="form-control" value="<?php echo htmlspecialchars($perfil['numId_usu']); ?>" readonly>
                        <small class="readonly-note">Este campo no se puede modificar</small>
                    </div>
                    <div class="form-group">
                        <label for="fech_nac_usu">Fecha de Nacimiento</label>
                        <input type="date" id="fech_nac_usu" name="fech_nac_usu" class="form-control" value="<?php echo htmlspecialchars($perfil['fech_nac_usu']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="gen_usu">Género</label>
                        <select id="gen_usu" name="gen_usu" class="form-control" required>
                            <option value="">Seleccionar...</option>
                            <option value="Masculino" <?php echo ($perfil['gen_usu'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                            <option value="Femenino" <?php echo ($perfil['gen_usu'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                            <option value="Otro" <?php echo ($perfil['gen_usu'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-address-book"></i> Información de Contacto
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="tel_usu">Teléfono</label>
                        <input type="tel" id="tel_usu" name="tel_usu" class="form-control" value="<?php echo htmlspecialchars($perfil['tel_usu'] ?? ''); ?>" placeholder="+57 XXX XXX XXXX">
                    </div>
                    <div class="form-group">
                        <label for="ema_usu">Correo Electrónico</label>
                        <input type="email" id="ema_usu" name="ema_usu" class="form-control" value="<?php echo htmlspecialchars($perfil['ema_usu']); ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-user-md"></i> Información Profesional
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="telefono_trabajo">Teléfono de Trabajo (Opcional)</label>
                        <input type="tel" id="telefono_trabajo" name="telefono_trabajo" class="form-control" value="<?php echo htmlspecialchars($perfil['telefono_trabajo'] ?? ''); ?>" placeholder="+57 XXX XXX XXXX">
                    </div>
                    <div class="form-group">
                        <label for="email_trabajo">Correo de Trabajo (Opcional)</label>
                        <input type="email" id="email_trabajo" name="email_trabajo" class="form-control" value="<?php echo htmlspecialchars($perfil['email_trabajo'] ?? ''); ?>" placeholder="correo@clinicasalus.com">
                    </div>
                    <div class="form-group">
                        <label for="notas_perfil">Notas Personales</label>
                        <textarea id="notas_perfil" name="notas_perfil" class="form-control" rows="3" placeholder="Información adicional sobre tu práctica médica..."><?php echo htmlspecialchars($perfil['notas_perfil'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
                <button type="button" onclick="window.location.href='../menus/medico_menu.php'" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<footer>
    <p>&copy; 2025 Clínica Salus. Todos los derechos reservados.</p>
</footer>

<script>
// Validación del formulario
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const emailInput = document.getElementById('ema_usu');
    const phoneInput = document.getElementById('tel_usu');

    form.addEventListener('submit', function(e) {
        // Validación básica del email
        if (emailInput.value && !isValidEmail(emailInput.value)) {
            alert('Por favor, introduce un correo electrónico válido.');
            e.preventDefault();
            return;
        }

        // Validación básica del teléfono (opcional)
        if (phoneInput.value && !isValidPhone(phoneInput.value)) {
            alert('Por favor, introduce un número de teléfono válido.');
            e.preventDefault();
            return;
        }
    });

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPhone(phone) {
        // Permitir + al inicio y solo números después
        const phoneRegex = /^\+?[0-9\s\-\(\)]+$/;
        return phoneRegex.test(phone) && phone.replace(/[^\d]/g, '').length >= 10;
    }

    // Marcar campos obligatorios
    const requiredInputs = document.querySelectorAll('input[required], select[required]');
    requiredInputs.forEach(input => {
        const label = input.previousElementSibling;
        if (label) {
            label.innerHTML += ' <span style="color: #dc3545;">*</span>';
        }
    });
});
</script>

</body>
</html>
