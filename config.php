<?php
/**
 * Archivo de configuración del sistema Clínica Salus
 * Ubicación: ClinicaSalus/config.php
 *
 * Este archivo centraliza todas las constantes de configuración
 * para facilitar el mantenimiento y despliegue.
 */

// ============================================================================
// CONFIGURACIÓN DE LA BASE DE DATOS
// ============================================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'Clinica_Salus');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ============================================================================
// CONFIGURACIÓN DE LA APLICACIÓN
// ============================================================================
define('APP_NAME', 'Clínica Salus');
define('APP_VERSION', '2.0.0');
define('APP_URL', 'http://localhost/ClinicaSalus');

// ============================================================================
// CONFIGURACIÓN DE SESIÓN
// ============================================================================
define('SESSION_LIFETIME', 3600); // 1 hora en segundos
define('SESSION_COOKIE_LIFETIME', 86400); // 24 horas en segundos

// ============================================================================
// CONFIGURACIÓN DE ROLES (Códigos)
// ============================================================================
define('ROL_ADMINISTRADOR', 1);
define('ROL_CLIENTE', 2);
define('ROL_MEDICO', 3);
define('ROL_AUXILIAR', 4);
define('ROL_RECEPCIONISTA', 5);

// ============================================================================
// CONFIGURACIÓN DE ESTADOS
// ============================================================================
define('ESTADO_ACTIVO', 1);
define('ESTADO_INACTIVO', 2);
define('ESTADO_PENDIENTE', 3);

// ============================================================================
// CONFIGURACIÓN DE ESTADOS DE TURNOS
// ============================================================================
define('TURNO_PENDIENTE', 'Pendiente');
define('TURNO_CONFIRMADO', 'Confirmado');
define('TURNO_CANCELADO', 'Cancelado');
define('TURNO_COMPLETADO', 'Completado');

// ============================================================================
// CONFIGURACIÓN DE RUTAS DE ARCHIVOS
// ============================================================================
define('PATH_ROOT', __DIR__);
define('PATH_CONTROLLER', PATH_ROOT . '/controller');
define('PATH_MODEL', PATH_ROOT . '/model');
define('PATH_VIEW', PATH_ROOT . '/view');
define('PATH_UPLOADS', PATH_ROOT . '/uploads');
define('PATH_LOGS', PATH_ROOT . '/logs');

// ============================================================================
// CONFIGURACIÓN DE LOGS
// ============================================================================
define('LOG_ENABLED', true);
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR
define('LOG_FILE', PATH_LOGS . '/app.log');

// ============================================================================
// CONFIGURACIÓN DE UPLOADS
// ============================================================================
define('UPLOAD_MAX_SIZE', 5242880); // 5MB en bytes
define('UPLOAD_ALLOWED_TYPES', [
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/pdf'
]);

// ============================================================================
// CONFIGURACIÓN DE EMAIL (si se implementa)
// ============================================================================
define('EMAIL_ENABLED', false);
define('EMAIL_SMTP_HOST', 'smtp.gmail.com');
define('EMAIL_SMTP_PORT', 587);
define('EMAIL_SMTP_USER', '');
define('EMAIL_SMTP_PASS', '');
define('EMAIL_FROM', 'noreply@clinicasalus.com');
define('EMAIL_FROM_NAME', 'Clínica Salus');

// ============================================================================
// CONFIGURACIÓN DE SEGURIDAD
// ============================================================================
define('PASSWORD_MIN_LENGTH', 8);
define('ENABLE_TWO_FACTOR', false);
define('SESSION_REGENERATE_ID', true);
define('CSRF_PROTECTION', true);

// ============================================================================
// CONFIGURACIÓN DE PAGINACIÓN
// ============================================================================
define('ITEMS_PER_PAGE', 10);
define('MAX_PAGE_LINKS', 5);

// ============================================================================
// CONFIGURACIÓN DE BACKUP
// ============================================================================
define('BACKUP_ENABLED', false);
define('BACKUP_PATH', PATH_ROOT . '/backups');
define('BACKUP_FREQUENCY', 'daily'); // daily, weekly, monthly

// ============================================================================
// FUNCIÓN DE INICIALIZACIÓN
// ============================================================================

/**
 * Inicializa la configuración de la aplicación
 */
function inicializar_configuracion() {
    // Establecer zona horaria
    date_default_timezone_set('America/Bogota');

    // Configurar manejo de errores
    if (LOG_ENABLED) {
        ini_set('log_errors', 'On');
        ini_set('error_log', LOG_FILE);
    }

    // Configurar límites de ejecución
    ini_set('max_execution_time', 300); // 5 minutos
    ini_set('memory_limit', '128M');

    // Configurar sesiones
    ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
    ini_set('session.cookie_lifetime', SESSION_COOKIE_LIFETIME);

    // Crear directorios necesarios
    crear_directorios_necesarios();
}

/**
 * Crea los directorios necesarios para la aplicación
 */
function crear_directorios_necesarios() {
    $directorios = [
        PATH_LOGS,
        PATH_UPLOADS,
        PATH_ROOT . '/backups',
        PATH_ROOT . '/temp'
    ];

    foreach ($directorios as $directorio) {
        if (!file_exists($directorio)) {
            mkdir($directorio, 0755, true);
        }
    }
}

/**
 * Obtiene la configuración de la base de datos como array
 * @return array Configuración de conexión
 */
function obtener_configuracion_bd() {
    return [
        'host' => DB_HOST,
        'dbname' => DB_NAME,
        'user' => DB_USER,
        'pass' => DB_PASS,
        'charset' => DB_CHARSET
    ];
}

// Inicializar configuración automáticamente
inicializar_configuracion();

// ============================================================================
// FIN DE CONFIGURACIÓN
// ============================================================================
?>
