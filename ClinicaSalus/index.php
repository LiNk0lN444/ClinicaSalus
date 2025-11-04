<?php

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Función simple para verificar archivos
function verificar_archivo($archivo) {
    return file_exists($archivo) ? '✅ Existe' : '❌ No existe';
}

// Información básica del servidor
$info_servidor = [
    'PHP Version' => PHP_VERSION,
    'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Desconocido',
    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Desconocido',
    'Current Directory' => __DIR__,
    'Fecha/Hora' => date('Y-m-d H:i:s')
];

// Verificación de archivos críticos
$archivos_criticos = [
    'config.php' => verificar_archivo('config.php'),
    'coneccion/conexion.php' => verificar_archivo('coneccion/conexion.php'),
    'ClinicaSalus.sql' => verificar_archivo('ClinicaSalus.sql'),
    'view/index.php' => verificar_archivo('view/index.php')
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏥 Clínica Salus - Inicio</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
        }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px 5px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        .btn-info:hover {
            background: #138496;
            transform: translateY(-2px);
        }
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin: 15px 0;
        }
        .status-item {
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: 500;
        }
        .status-ok {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
            <h1>🏥 Clínica Salus</h1>
            <p>Sistema de gestión de turnos médicos</p>
        </div>

        <h2>📊 Información del Servidor</h2>
        <div class="info-grid">
            <?php foreach ($info_servidor as $clave => $valor): ?>
            <div class="info-item">
                <strong><?php echo htmlspecialchars($clave); ?>:</strong>
                <?php echo htmlspecialchars($valor); ?>
            </div>
            <?php endforeach; ?>
        </div>

        <h2>🔍 Verificación de Archivos Críticos</h2>
        <div class="status-grid">
            <?php foreach ($archivos_criticos as $archivo => $estado): ?>
            <div class="status-item <?php echo strpos($estado, '✅') !== false ? 'status-ok' : 'status-error'; ?>">
                <strong><?php echo htmlspecialchars($archivo); ?></strong><br>
                <?php echo $estado; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <h2>🚀 Acciones Disponibles</h2>
        <div style="text-align: center; margin: 20px 0;">
            <?php if (file_exists('view/index.php')): ?>
            <a href="view/index.php" class="btn btn-primary">Ver Página Principal</a>
            <?php endif; ?>

            <?php if (file_exists('install.php')): ?>
            <a href="install.php" class="btn btn-success">Verificar Instalación</a>
            <?php endif; ?>

            <a href="basic.php" class="btn btn-info">Página Básica de Prueba</a>
        </div>

        <h2>🔧 Solución de Problemas</h2>
        <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #ffc107;">
            <h3>¿Sigues viendo error 500?</h3>
            <ol>
                <li><strong>Verificar XAMPP:</strong> Asegúrate de que esté ejecutándose</li>
                <li><strong>Revisar permisos:</strong> Los archivos deben ser legibles</li>
                <li><strong>Verificar PHP:</strong> Usa <code>basic.php</code> para probar</li>
                <li><strong>Consultar logs:</strong> Revisa los logs de errores de XAMPP</li>
            </ol>
        </div>

        <h2>📞 Información de Contacto</h2>
        <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #007bff;">
            <p><strong>¿Necesitas ayuda?</strong></p>
            <p><strong>Administrador:</strong> miguel.h@clinicavitalis.com</p>
            <p><strong>Teléfono:</strong> +57 321 566 6370</p>
        </div>

        <div class="footer">
            <p><strong>Clínica Salus</strong> - Sistema de Gestión de Turnos</p>
            <p>Generado: <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>
