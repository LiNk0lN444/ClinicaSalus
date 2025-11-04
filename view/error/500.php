<?php
/**
 * Página de error 500 - Error interno del servidor
 * Ubicación: ClinicaSalus/view/error/500.php
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error interno - Clínica Salus</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #ff6b6b;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .error-title {
            font-size: 28px;
            margin: 20px 0;
            color: #333;
        }
        .error-message {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .error-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-primary {
            background: #ff6b6b;
            color: white;
        }
        .btn-primary:hover {
            background: #ee5a24;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        .btn-secondary:hover {
            background: #cbd5e0;
            transform: translateY(-2px);
        }
        .icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #718096;
            font-size: 14px;
        }
        .contact-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: left;
        }
        .contact-info h3 {
            margin-top: 0;
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="icon">⚠️</div>
        <h1 class="error-code">500</h1>
        <h2 class="error-title">Error interno del servidor</h2>
        <p class="error-message">
            Ha ocurrido un error inesperado en el servidor.
            Nuestro equipo ha sido notificado y estamos trabajando para solucionarlo.
        </p>

        <div class="contact-info">
            <h3>¿Necesitas ayuda?</h3>
            <p><strong>Administrador:</strong> miguel.h@clinicavitalis.com</p>
            <p><strong>Teléfono:</strong> +57 321 566 6370</p>
        </div>

        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-primary">Regresar</a>
            <a href="../login.php" class="btn btn-secondary">Ir al Login</a>
        </div>

        <div class="footer">
            <p><strong>Clínica Salus</strong> - Sistema de Gestión de Turnos</p>
            <p>Error reportado automáticamente | <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>
    </div>

    <script>
        // Reportar error automáticamente
        window.addEventListener('load', function() {
            // Aquí podrías agregar código para reportar el error
            console.log('Error 500 ocurrido en: ' + window.location.href);
        });
    </script>
</body>
</html>
