<?php
// registro.php (Ruta asumida: vistas/registro.php)
session_start();

// Redirigir si el usuario ya está logueado
if (isset($_SESSION['cod_usu'])) {
    // Si la sesión existe, redirigimos inmediatamente al menú
    header("Location: ../menu_paciente.php");
    exit();
}

// Lógica para inicializar el array de tipos de identificación
$tipos_identificacion = [
    'CC' => 'Cédula de Ciudadanía',
    'TI' => 'Tarjeta de Identidad',
    'CE' => 'Cédula de Extranjería',
    'PA' => 'Pasaporte'
];

// Función para obtener el mensaje de error (si existe)
function get_error_message($error_code) {
    switch ($error_code) {
        case 'campos_vacios':
            return "Por favor, complete todos los campos obligatorios.";
        case 'password_mismatch':
            return "Las contraseñas no coinciden.";
        case 'email_existente':
            return "El correo electrónico ya está registrado.";
        case 'identificacion_existente':
            return "El número de identificación ya está registrado.";
        case 'error_registro':
            return "Error al intentar registrar el usuario. Intente de nuevo.";
        case 'conexion_db': // Añadido para mejor diagnóstico
            return "Error de conexión con la base de datos. Contacte a soporte.";
        default:
            return "Ocurrió un error desconocido. Intente de nuevo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    </head>
<body>
    
    <a href="login.php" class="back-link" title="Volver a Iniciar Sesión">⬅</a>
    
    <div class="registro-container">
        <h2>Registro de Nuevo Paciente</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <?php echo get_error_message(htmlspecialchars($_GET['error'])); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="../controller/registro.controller.php"> 
            
            <div class="form-grid">
                
                <div class="form-group full-width">
                    <label for="nombre_completo">Nombre Completo</label>
                    <div class="input-wrapper">
                        <input type="text" id="nombre_completo" name="nombre_completo" required autocomplete="name"
                                 value="<?php echo htmlspecialchars($_GET['nombre_completo'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="tipo_identificacion">Tipo de Identificación</label>
                    <div class="input-wrapper">
                        <select id="tipo_identificacion" name="tipo_identificacion" required>
                            <option value="">Seleccione</option>
                            <?php 
                            $selected_tipo = htmlspecialchars($_GET['tipo_identificacion'] ?? '');
                            foreach ($tipos_identificacion as $value => $label): ?>
                                <option value="<?php echo $value; ?>" 
                                    <?php echo ($selected_tipo === $value) ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="identificacion">Número de Identificación</label>
                    <div class="input-wrapper">
                        <input type="text" id="identificacion" name="identificacion" required 
                                 pattern="[0-9]+" title="Solo se permiten números"
                                 value="<?php echo htmlspecialchars($_GET['identificacion'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" required autocomplete="email"
                                 value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="new-password">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirmar Contraseña</label>
                    <div class="input-wrapper">
                        <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password">
                    </div>
                </div>

            </div>

            <button class="btn-submit" type="submit">Registrarse</button>
        </form>

        <div class="login-link">
            ¿Ya tienes una cuenta? <a href="login.php">Iniciar Sesión</a>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>