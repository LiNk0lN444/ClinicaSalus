<?php
/**
 * Script de prueba para diagnosticar problemas con el sistema de turnos
 * Este script verifica paso a paso el funcionamiento del sistema
 */

// Incluir archivos necesarios
require_once 'config.php';
require_once 'coneccion/conexion.php';
require_once 'model/turno.php';
require_once 'model/gestion.servicios.php';

echo "<h1>🔧 DIAGNÓSTICO DEL SISTEMA DE TURNOS</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: #28a745; }
    .error { color: #dc3545; }
    .warning { color: #ffc107; }
    .info { color: #17a2b8; }
    .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    .test-title { font-weight: bold; margin-bottom: 10px; }
</style>";

try {
    // TEST 1: Conexión a la base de datos
    echo "<div class='test-section'>";
    echo "<div class='test-title'>TEST 1: Conexión a Base de Datos</div>";
    $conn = conectarBD();
    if ($conn) {
        echo "<span class='success'>✅ Conexión exitosa a la base de datos</span><br>";
        echo "Base de datos: " . DB_NAME . "<br>";
        echo "Host: " . DB_HOST . "<br>";
    } else {
        echo "<span class='error'>❌ Error de conexión a la base de datos</span><br>";
        exit();
    }
    $conn->close();
    echo "</div>";

    // TEST 2: Verificar estructura de tablas
    echo "<div class='test-section'>";
    echo "<div class='test-title'>TEST 2: Estructura de Tablas</div>";
    $conn = conectarBD();

    // Verificar tabla turnos
    $result = $conn->query("SHOW TABLES LIKE 'turnos'");
    if ($result->num_rows > 0) {
        echo "<span class='success'>✅ Tabla 'turnos' existe</span><br>";

        // Verificar estructura de cod_tur
        $result = $conn->query("DESCRIBE turnos");
        $estructura_correcta = false;
        while ($row = $result->fetch_assoc()) {
            if ($row['Field'] == 'cod_tur' && strpos($row['Type'], 'char(4)') !== false) {
                echo "<span class='success'>✅ Campo cod_tur es CHAR(4) - CORRECTO</span><br>";
                $estructura_correcta = true;
                break;
            }
        }
        if (!$estructura_correcta) {
            echo "<span class='error'>❌ Campo cod_tur no es CHAR(4) - REVISE EL ESQUEMA</span><br>";
        }
    } else {
        echo "<span class='error'>❌ Tabla 'turnos' no existe</span><br>";
    }

    // Verificar tabla servicios
    $result = $conn->query("SHOW TABLES LIKE 'servicios'");
    if ($result->num_rows > 0) {
        echo "<span class='success'>✅ Tabla 'servicios' existe</span><br>";
    } else {
        echo "<span class='error'>❌ Tabla 'servicios' no existe</span><br>";
    }

    // Verificar tabla usuario
    $result = $conn->query("SHOW TABLES LIKE 'usuario'");
    if ($result->num_rows > 0) {
        echo "<span class='success'>✅ Tabla 'usuario' existe</span><br>";
    } else {
        echo "<span class='error'>❌ Tabla 'usuario' no existe</span><br>";
    }

    $conn->close();
    echo "</div>";

    // TEST 3: Datos de prueba
    echo "<div class='test-section'>";
    echo "<div class='test-title'>TEST 3: Datos de Prueba</div>";

    // Verificar servicios
    $servicios = Servicio::listar();
    echo "Servicios disponibles: " . count($servicios) . "<br>";
    if (count($servicios) > 0) {
        echo "<span class='success'>✅ Servicios encontrados</span><br>";
        foreach ($servicios as $servicio) {
            echo "  - " . $servicio['nom_ser'] . " (ID: " . $servicio['cod_ser'] . ")<br>";
        }
    } else {
        echo "<span class='error'>❌ No hay servicios disponibles</span><br>";
    }

    // Verificar médicos
    $medicos = Turno::listarMedicos();
    echo "<br>Médicos disponibles: " . count($medicos) . "<br>";
    if (count($medicos) > 0) {
        echo "<span class='success'>✅ Médicos encontrados</span><br>";
        foreach ($medicos as $medico) {
            echo "  - " . $medico['nom_usu'] . " " . $medico['ape_usu'] . " (ID: " . $medico['cod_usu'] . ")<br>";
        }
    } else {
        echo "<span class='warning'>⚠️  No hay médicos disponibles (cod_rol = 3)</span><br>";
    }

    echo "</div>";

    // TEST 4: Intentar crear un turno de prueba
    echo "<div class='test-section'>";
    echo "<div class='test-title'>TEST 4: Crear Turno de Prueba</div>";

    if (count($servicios) > 0 && count($medicos) > 0) {
        $cod_ser = $servicios[0]['cod_ser'];
        $cod_usu = 3; // Usuario paciente de prueba
        $fecha_tur = date('Y-m-d', strtotime('+1 day')); // Mañana
        $hora_tur = '10:00';
        $cod_med = $medicos[0]['cod_usu'];

        echo "Intentando crear turno:<br>";
        echo "Servicio ID: $cod_ser<br>";
        echo "Paciente ID: $cod_usu<br>";
        echo "Fecha: $fecha_tur<br>";
        echo "Hora: $hora_tur<br>";
        echo "Médico ID: $cod_med<br>";
        echo "<br>";

        $resultado = Turno::agregar((string)$cod_ser, (string)$cod_usu, $fecha_tur, $hora_tur, $cod_med);

        if ($resultado) {
            echo "<span class='success'>✅ Turno creado exitosamente</span><br>";

            // Mostrar el turno creado
            $turnos = Turno::listar(null, null, (string)$cod_usu);
            if (count($turnos) > 0) {
                $ultimo_turno = end($turnos);
                echo "Último turno creado:<br>";
                echo "Código: " . $ultimo_turno['cod_tur'] . "<br>";
                echo "Servicio: " . $ultimo_turno['nom_ser'] . "<br>";
                echo "Fecha: " . $ultimo_turno['fecha_tur'] . "<br>";
                echo "Hora: " . $ultimo_turno['hora_tur'] . "<br>";
            }
        } else {
            echo "<span class='error'>❌ Error al crear turno</span><br>";
            echo "<span class='info'>🔍 Revisar logs de errores para más detalles</span><br>";
        }
    } else {
        echo "<span class='error'>❌ No hay suficientes datos para crear turno de prueba</span><br>";
        echo "Se necesitan servicios y médicos disponibles<br>";
    }
    echo "</div>";

    // TEST 5: Verificar permisos de archivos
    echo "<div class='test-section'>";
    echo "<div class='test-title'>TEST 5: Permisos de Archivos</div>";

    $archivos_criticos = [
        'controller/paciente_controller_turnos.php',
        'model/turno.php',
        'coneccion/conexion.php',
        'view/menus/paciente_turnos.php'
    ];

    foreach ($archivos_criticos as $archivo) {
        if (file_exists($archivo)) {
            echo "<span class='success'>✅ $archivo existe</span><br>";
        } else {
            echo "<span class='error'>❌ $archivo NO existe</span><br>";
        }
    }
    echo "</div>";

    // TEST 6: Simulación de solicitud POST
    echo "<div class='test-section'>";
    echo "<div class='test-title'>TEST 6: Simulación de Solicitud</div>";

    echo "<form method='POST' action='controller/paciente_controller_turnos.php'>";
    echo "<input type='hidden' name='accion' value='agregar'>";
    echo "<input type='hidden' name='cod_ser' value='1'>";
    echo "<input type='hidden' name='fecha_tur' value='" . date('Y-m-d', strtotime('+2 days')) . "'>";
    echo "<input type='hidden' name='hora_tur' value='14:30'>";
    echo "<input type='hidden' name='cod_med' value='2'>";
    echo "<button type='submit' style='padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px;'>";
    echo "🚀 Probar Solicitud de Turno";
    echo "</button>";
    echo "</form>";
    echo "<br><span class='info'>Este formulario simula una solicitud real de turno</span>";
    echo "</div>";

} catch (Exception $e) {
    echo "<div class='test-section'>";
    echo "<div class='test-title'>ERROR GENERAL</div>";
    echo "<span class='error'>❌ Error durante el diagnóstico: " . $e->getMessage() . "</span>";
    echo "</div>";
}

echo "<hr>";
echo "<h3>📋 RESUMEN DEL DIAGNÓSTICO</h3>";
echo "<p>Este script verifica todos los componentes necesarios para que el sistema de turnos funcione correctamente.</p>";
echo "<p>Si algún test falla, indica el área específica que necesita atención.</p>";
echo "<p><a href='view/index.php' style='color: #007bff;'>← Volver al inicio</a></p>";
?>
