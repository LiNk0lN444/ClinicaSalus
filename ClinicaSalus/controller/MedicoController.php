<?php
// CRÍTICO: Iniciar la sesión al principio.
session_start(); 

// === MEJORA 1: Manejo de Rutas y Referencias ===
// Usar rutas relativas al proyecto o constantes de ruta si es posible.
// Se asume que este script está dentro de 'controller/' y el modelo en 'model/'.
require_once '../model/TurnoMedico.php';

// Encabezados de caché
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// -----------------------------------------------------------
// === LÓGICA DE SESIÓN Y AUTENTICACIÓN (CRÍTICO) ===
// -----------------------------------------------------------

// MEJORA 2: La lógica de control de acceso debe ser estricta.
// Si el usuario no está logueado, se le debe redirigir al login.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Redirigir al login si no está autenticado
    header("Location: ../view/login.php?error=no_autenticado");
    exit();
}

// Opcional: Verificar que el rol sea de MÉDICO para prevenir acceso indebido (Autorización)
// Asumiendo que el código de rol para Médico es 3 (basado en el código SQL) o 11 (basado en el controlador de login anterior)
$ROL_MEDICO = 3; 

if ((int)$_SESSION['usuario_rol'] !== $ROL_MEDICO) {
    // Redirigir si el rol no es el esperado
    // Destruir la sesión por seguridad
    session_unset();
    session_destroy();
    header("Location: ../view/login.php?error=acceso_denegado_rol_invalido");
    exit();
}


// El cod_usu del médico siempre debe venir de la sesión validada.
$cod_med_logeado = (int)$_SESSION['cod_usu'];

// -----------------------------------------------------------
// === Obtención de Datos ===
// -----------------------------------------------------------

// MEJORA 3: Inicialización del Modelo
$turnoMedicoModel = new TurnoMedico();

// Obtener los datos para las tarjetas y la tabla
// Asegúrate de que las funciones del modelo manejen la posible ausencia de datos
$proximaCita = $turnoMedicoModel->obtenerProximaCita($cod_med_logeado);
$totalCitasHoy = $turnoMedicoModel->getTotalCitasHoy($cod_med_logeado);
$todosLosTurnos = $turnoMedicoModel->obtenerTodosLosTurnos($cod_med_logeado);

// Estas variables estarán disponibles para ser incluidas en la vista:
// $proximaCita, $totalCitasHoy, $todosLosTurnos

// NOTA: Si este script es un controlador MVC, la siguiente línea sería la inclusión de la vista:
// require_once '../view/menus/menu_medico.php';

?>