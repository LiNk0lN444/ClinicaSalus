<?php


session_start();

require_once '../../../config/database.php';


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: ../vistas/registro.php");
    exit();
}

// 3. Recolección y saneamiento de datos
$nombre_completo = trim($_POST['nombre_completo'] ?? '');
$tipo_identificacion = trim($_POST['tipo_identificacion'] ?? '');
$identificacion = trim($_POST['identificacion'] ?? '');
// Saneamiento de email para eliminar caracteres no válidos.
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

// Array para mantener los datos de rellenado en caso de error
$data_fill = [
    'nombre_completo' => urlencode($nombre_completo),
    'tipo_identificacion' => urlencode($tipo_identificacion),
    'identificacion' => urlencode($identificacion),
    'email' => urlencode($email)
];
$data_query = http_build_query($data_fill);


// 4. Validación Inicial
if (empty($nombre_completo) || empty($tipo_identificacion) || empty($identificacion) || empty($email) || empty($password) || empty($password_confirm)) {
    header("Location: ../vistas/registro.php?error=campos_vacios&" . $data_query);
    exit();
}

if ($password !== $password_confirm) {
    header("Location: ../vistas/registro.php?error=password_mismatch&" . $data_query);
    exit();
}

// 5. Verificación de Existencia (Email e Identificación)
// Asegúrate de que $pdo esté definido por '../config/database.php'
$sql_check = "SELECT cod_usu, email, identificacion FROM pacientes WHERE email = :email OR identificacion = :id LIMIT 1";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->execute(['email' => $email, 'id' => $identificacion]);
$user_exist = $stmt_check->fetch(PDO::FETCH_ASSOC);

if ($user_exist) {
    if ($user_exist['email'] === $email) {
        header("Location: ../vistas/registro.php?error=email_existente&" . $data_query);
    } elseif ($user_exist['identificacion'] === $identificacion) {
        header("Location: ../vistas/registro.php?error=identificacion_existente&" . $data_query);
    }
    exit();
}

// 6. Preparación para la inserción
$password_hashed = password_hash($password, PASSWORD_DEFAULT); // ¡ESENCIAL!

$sql_insert = "INSERT INTO pacientes (nombre_completo, tipo_identificacion, identificacion, email, password) 
               VALUES (:nombre, :tipo_id, :id_num, :email, :pass)";

try {
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->execute([
        'nombre' => $nombre_completo,
        'tipo_id' => $tipo_identificacion,
        'id_num' => $identificacion,
        'email' => $email,
        'pass' => $password_hashed
    ]);

    // Obtener el ID del usuario recién insertado
    // Nota: Esto varía según tu método de DB. Si usas PDO, puedes usar lastInsertId().
    $nuevo_cod_usu = $pdo->lastInsertId(); 

    // 7. INICIO DE SESIÓN AUTOMÁTICO (El paso clave para el "ingreso")
    if ($nuevo_cod_usu) {
        // Mejor práctica: asegurar que el valor de sesión crítico sea un entero.
        $_SESSION['cod_usu'] = (int) $nuevo_cod_usu; 
        $_SESSION['nombre'] = $nombre_completo;
        // Puedes añadir más datos aquí (ej: 'rol' si lo manejas)
        
        // Redirección exitosa al menú principal del paciente
        header("Location: ../menu_paciente.php"); 
        exit();
    } else {
        // Fallo en la inserción sin excepción (raro, pero posible)
        header("Location: ../vistas/registro.php?error=error_registro&" . $data_query);
        exit();
    }

} catch (PDOException $e) {
    // Si la inserción falla por un error de DB
    // En producción, solo mostrar un error genérico. Para debug, puedes mostrar $e->getMessage()
    header("Location: ../vistas/registro.php?error=error_registro&" . $data_query);
    exit();
}