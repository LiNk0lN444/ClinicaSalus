<?php
/**
 * Script de instalación del sistema Clínica Salus
 * Ubicación: ClinicaSalus/install.php
 *
 * Ejecutar este script para verificar y configurar la instalación
 */

// ============================================================================
// INICIAR CONFIGURACIÓN
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ============================================================================
// FUNCIONES DE VERIFICACIÓN
// ============================================================================

/**
 * Verifica si la extensión mysqli está disponible
 */
function verificar_mysqli() {
    return extension_loaded('mysqli') ?
        '<span style="color: green;">✓ Disponible</span>' :
        '<span style="color: red;">✗ No disponible</span>';
}

/**
 * Verifica permisos de escritura en directorios
 */
function verificar_permisos_directorio($directorio) {
    $escribible = is_writable($directorio);
    return $escribible ?
        '<span style="color: green;">✓ Escribible</span>' :
        '<span style="color: red;">✗ No escribible</span>';
}

/**
 * Verifica si existe el archivo de configuración
 */
function verificar_configuracion() {
    $existe = file_exists('config.php');
    return $existe ?
        '<span style="color: green;">✓ Configurado</span>' :
        '<span style="color: orange;">⚠ No encontrado</span>';
}

/**
 * Intenta conectar con la base de datos
 */
function verificar_conexion_bd() {
    try {
        if (!file_exists('coneccion/conexion.php')) {
            return '<span style="color: red;">✗ Archivo de conexión no encontrado</span>';
        }

        require_once 'coneccion/conexion.php';

        $conn = conectarBD();
        if ($conn instanceof mysqli && !$conn->connect_error) {
            $conn->close();
            return '<span style="color: green;">✓ Conexión exitosa</span>';
        } else {
            return '<span style="color: red;">✗ Error de conexión</span>';
        }
    } catch (Exception $e) {
        return '<span style="color: red;">✗ Error: ' . $e->getMessage() . '</span>';
    }
}

/**
 * Verifica si la base de datos existe
 */
function verificar_base_datos() {
    try {
        require_once 'coneccion/conexion.php';
        $conn = conectarBD();

        $result = $conn->query("SHOW DATABASES LIKE 'Clinica_Salus'");
        $existe = $result->num_rows > 0;

        $result->free();
        $conn->close();

        return $existe ?
            '<span style="color: green;">✓ Base de datos existe</span>' :
            '<span style="color: orange;">⚠ Base de datos no existe</span>';
    } catch (Exception $e) {
        return '<span style="color: red;">✗ Error al verificar BD</span>';
    }
}

// ============================================================================
// HTML DE LA PÁGINA DE INSTALACIÓN
// ============================================================================
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - Clínica Salus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .section {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .success { color: #28a745; }
        .warning { color: #ffc107; }
        .error { color: #dc3545; }
        .status-item {
            margin: 10px 0;
            padding: 8px;
            background: white;
            border-radius: 3px;
        }
        .button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        .button:hover {
            background: #0056b3;
        }
        .button.secondary {
            background: #6c757d;
        }
        .button.secondary:hover {
            background: #545b62;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏥 Clínica Salus - Verificación de Instalación</h1>
            <p>Sistema de gestión de turnos médicos</p>
        </div>

        <div class="section">
            <h2>📋 Verificación del Sistema</h2>

            <div class="status-item">
                <strong>Extensión MySQLi:</strong> <?php echo verificar_mysqli(); ?>
            </div>

            <div class="status-item">
                <strong>Archivo de configuración:</strong> <?php echo verificar_configuracion(); ?>
            </div>

            <div class="status-item">
                <strong>Conexión a base de datos:</strong> <?php echo verificar_conexion_bd(); ?>
            </div>

            <div class="status-item">
                <strong>Base de datos:</strong> <?php echo verificar_base_datos(); ?>
            </div>
        </div>

        <div class="section">
            <h2>📁 Verificación de Directorios</h2>

            <div class="status-item">
                <strong>Directorio coneccion/:</strong> <?php echo verificar_permisos_directorio('coneccion'); ?>
            </div>

            <div class="status-item">
                <strong>Directorio logs/:</strong> <?php echo verificar_permisos_directorio('logs'); ?>
            </div>

            <div class="status-item">
                <strong>Directorio uploads/:</strong> <?php echo verificar_permisos_directorio('uploads'); ?>
            </div>
        </div>

        <div class="section">
            <h2>🚀 Próximos Pasos</h2>
            <p>Si todas las verificaciones muestran ✓, el sistema está listo para usar.</p>

            <div style="margin: 20px 0;">
                <a href="view/login.php" class="button">Ir al Login</a>
                <a href="README.md" class="button secondary">Ver Documentación</a>
            </div>

            <h3>Credenciales de Prueba:</h3>
            <table style="width: 100%; border-collapse: collapse; margin: 10px 0;">
                <thead>
                    <tr style="background: #e9ecef;">
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Usuario</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Correo</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Contraseña</th>
                        <th style="padding: 8px; border: 1px solid #dee2e6;">Rol</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">Miguel Hernandez</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">miguel.h@clinicavitalis.com</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">123Admin</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">Administrador</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">Laura Gomez</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">laura.gomez@clinicavitalis.com</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">docLaura</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">Médico</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">Juan Pérez</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">juan@paciente.com</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">contrasena</td>
                        <td style="padding: 8px; border: 1px solid #dee2e6;">Paciente</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>🔧 Solución de Problemas</h2>

            <h3>Si la conexión falla:</h3>
            <ol>
                <li>Verifique que XAMPP/WAMP esté ejecutándose</li>
                <li>Ejecute el archivo <code>ClinicaSalus.sql</code> en phpMyAdmin</li>
                <li>Verifique las credenciales en <code>config.php</code></li>
            </ol>

            <h3>Si los permisos de directorio fallan:</h3>
            <ol>
                <li>Asegúrese de que los directorios logs/ y uploads/ existan</li>
                <li>Verifique permisos de escritura en los directorios</li>
                <li>En Linux/Mac, use: <code>chmod 755 directorio/</code></li>
            </ol>
        </div>

        <div class="footer">
            <p><strong>Clínica Salus</strong> - Sistema de Gestión de Turnos Médicos</p>
            <p>Versión 2.0.0 | Última actualización: <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>
