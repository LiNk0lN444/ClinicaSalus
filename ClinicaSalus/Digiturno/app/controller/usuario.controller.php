<?php
// CRÍTICO: No iniciar la sesión aquí, ya que este script solo maneja el registro y redirige.

require_once "../model/Usuario.php";

// Encabezados para evitar la caché en peticiones POST.
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// -----------------------------------------------------------
// ## Lógica de Registro de Usuario (POST)
// -----------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['registrar'])) {
    
    // 1. SEGURIDAD: Sanitización y Validación de Entradas
    
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $apellido = filter_input(INPUT_POST, 'apellido', FILTER_SANITIZE_STRING);
    $identificacion = filter_input(INPUT_POST, 'identificacion', FILTER_SANITIZE_STRING);
    $correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL); // Validar formato de email
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
    $direccion = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_STRING);
    $fecha_nac = filter_input(INPUT_POST, 'fecha_nac', FILTER_SANITIZE_STRING);
    $tipo_identificacion = filter_input(INPUT_POST, 'tipo_identificacion', FILTER_VALIDATE_INT);
    $clave_raw = $_POST['clave'] ?? ''; // Tomamos la clave directamente para el hashing
    
    // 2. Validación Crítica
    
    if (empty($nombre) || empty($apellido) || empty($identificacion) || !$correo || empty($clave_raw) || !$tipo_identificacion) {
        header("Location: ../../registro.php?error=datos_obligatorios_incompletos");
        exit();
    }
    
    // 3. SEGURIDAD: Hashing de la Contraseña (CRÍTICO) 🚨
    $clave_hasheada = password_hash($clave_raw, PASSWORD_DEFAULT);

    // 4. Verificación de Correo Existente
    if (Usuario::verificarCorreo($correo)) {
        header("Location: ../../registro.php?error=correo_existe");
        exit();
    }

    // 5. Asignación de Valores por Defecto
    // Asignamos un rol por defecto (rol 2 para cliente/paciente)
    $rol_defecto = 2;

    // Asignamos el estado por defecto (estado 1 para Activo - asumiendo que 'Activo' tiene cod_est = 1)
    $estado_defecto = 1;

    // 6. Registro
    if (Usuario::registrar(
        $nombre,
        $apellido,
        $identificacion,
        $tipo_identificacion,
        $correo,
        $telefono, // Asegúrate de que este campo pueda ser NULL en el modelo si es opcional
        $direccion, // Asegúrate de que este campo pueda ser NULL en el modelo si es opcional
        $fecha_nac, // Asegúrate de que este campo pueda ser NULL en el modelo si es opcional
        $rol_defecto,
        $estado_defecto,
        $clave_hasheada // Usamos la clave hasheada
    )) {
        header("Location: ../view/login.php?mensaje=registro_exitoso");
        exit();
    } else {
        header("Location: ../../registro.php?error=registro_fallido");
        exit();
    }
} else {
    // Si se accede a este controlador sin la acción 'registrar'
    header("Location: ../../registro.php");
    exit();
}
?>