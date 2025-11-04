<?php
/**
 * Versión simple de prueba - sin dependencias externas
 */

// Configuración mínima
echo "<h1>🏥 Clínica Salus - Prueba Simple</h1>";
echo "<p>✅ PHP está funcionando correctamente</p>";
echo "<p>📅 " . date('Y-m-d H:i:s') . "</p>";
echo "<p>🌐 Servidor: " . ($_SERVER['SERVER_NAME'] ?? 'Desconocido') . "</p>";

// Información del sistema
echo "<h2>📊 Información del Sistema:</h2>";
echo "<ul>";
echo "<li>PHP Version: " . phpversion() . "</li>";
echo "<li>Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Desconocido') . "</li>";
echo "<li>Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Desconocido') . "</li>";
echo "<li>Current Directory: " . __DIR__ . "</li>";
echo "</ul>";

// Verificación de archivos críticos
echo "<h2>🔍 Verificación de Archivos:</h2>";
$archivos_criticos = [
    'config.php' => 'Configuración',
    'coneccion/conexion.php' => 'Conexión BD',
    'ClinicaSalus.sql' => 'Base de datos',
    'view/index.php' => 'Página principal'
];

foreach ($archivos_criticos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "<p style='color: green;'>✅ $descripcion: $archivo</p>";
    } else {
        echo "<p style='color: red;'>❌ $descripcion: $archivo (NO ENCONTRADO)</p>";
    }
}

// Enlaces de navegación
echo "<h2>🔗 Enlaces de Prueba:</h2>";
echo "<div style='margin: 20px 0;'>";
echo "<a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; margin: 5px; border-radius: 5px;'>Probar Index Principal</a>";
echo "<a href='install.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; margin: 5px; border-radius: 5px;'>Verificar Instalación</a>";
echo "<a href='view/index.php' style='background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; margin: 5px; border-radius: 5px;'>Página Principal</a>";
echo "</div>";

// Información de errores
echo "<h2>🚨 Diagnóstico de Errores:</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #007bff;'>";
echo "<p><strong>Si ves este mensaje:</strong> La configuración básica funciona correctamente.</p>";
echo "<p><strong>Si recibes error 500:</strong> Puede ser problema de permisos o configuración del servidor.</p>";
echo "<p><strong>Solución:</strong> Verifica que los archivos tengan permisos de lectura adecuados.</p>";
echo "</div>";

// Información de soporte
echo "<h2>📞 Información de Soporte:</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #ffc107;'>";
echo "<p><strong>¿Necesitas ayuda?</strong></p>";
echo "<p>1. Verifica que XAMPP esté ejecutándose</p>";
echo "<p>2. Asegúrate de que el puerto 8080 esté disponible</p>";
echo "<p>3. Revisa los permisos de los archivos</p>";
echo "<p>4. Consulta el archivo de logs de errores</p>";
echo "</div>";

// Footer
echo "<hr style='margin: 30px 0;'>";
echo "<footer style='text-align: center; color: #6c757d;'>";
echo "<p><strong>Clínica Salus</strong> - Sistema de Gestión de Turnos</p>";
echo "<p>Archivo de prueba generado: " . date('d/m/Y H:i:s') . "</p>";
echo "</footer>";
?>
