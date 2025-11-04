<?php
// Iniciar sesión para poder destruirla
session_start();

// Destruir todas las variables de sesión
session_unset();

// Destruir la sesión
session_destroy();

// Redirigir al login con un mensaje de éxito
header("Location: ../view/login.php?logout=success");
exit();
?>
