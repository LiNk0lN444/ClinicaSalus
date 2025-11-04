<?php
// auth_check.php - Archivo de verificación de autenticación y roles
session_start();

/**
 * Función para verificar si el usuario está autenticado
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['cod_usu']) && isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

/**
 * Función para obtener el rol del usuario actual
 * @return int|null
 */
function getUserRole() {
    return $_SESSION['usuario_rol'] ?? null;
}

/**
 * Función para verificar si el usuario tiene un rol específico
 * @param int $requiredRole
 * @return bool
 */
function hasRole($requiredRole) {
    return getUserRole() === $requiredRole;
}

/**
 * Función para redirigir según el rol del usuario
 */
function redirectToDashboard() {
    $role = getUserRole();
    
    switch ($role) {
        case 1: // Administrador
            header("Location: menus/menu_admin.php");
            break;
        case 2: // Paciente
            header("Location: menu_paciente.php");
            break;
        case 3: // Médico
            header("Location: menus/medico_menu.php");
            break;
        case 4: // Auxiliar
            header("Location: menus/menu_admin.php");
            break;
        case 5: // Recepcionista
            header("Location: menus/menu_admin.php");
            break;
        default:
            header("Location: index.php");
            break;
    }
    exit();
}

/**
 * Función para requerir autenticación
 * Redirige al login si no está autenticado
 */
function requireAuth() {
    if (!isLoggedIn()) {
        header("Location: login.php?error=no_logueado");
        exit();
    }
}

/**
 * Función para requerir un rol específico
 * @param int|array $requiredRoles
 */
function requireRole($requiredRoles) {
    requireAuth();
    
    $userRole = getUserRole();
    $roles = is_array($requiredRoles) ? $requiredRoles : [$requiredRoles];
    
    if (!in_array($userRole, $roles)) {
        // Si el usuario no tiene el rol requerido, redirigir a su dashboard
        redirectToDashboard();
    }
}

/**
 * Función para obtener información del usuario actual
 * @return array
 */
function getCurrentUser() {
    return [
        'id' => $_SESSION['cod_usu'] ?? null,
        'name' => $_SESSION['usuario_nombre'] ?? 'Usuario',
        'role' => getUserRole(),
        'role_name' => getRoleName(getUserRole())
    ];
}

/**
 * Función para obtener el nombre del rol
 * @param int $role
 * @return string
 */
function getRoleName($role) {
    $roles = [
        1 => 'Administrador',
        2 => 'Paciente',
        3 => 'Médico',
        4 => 'Auxiliar',
        5 => 'Recepcionista'
    ];
    
    return $roles[$role] ?? 'Desconocido';
}

/**
 * Función para verificar si el usuario puede acceder a una página específica
 * @param string $page
 * @return bool
 */
function canAccessPage($page) {
    $role = getUserRole();
    
    // Definir permisos por página
    $permissions = [
        'menu_admin.php' => [1, 4, 5], // Admin, Auxiliar, Recepcionista
        'medico_menu.php' => [3], // Médico
        'menu_paciente.php' => [2], // Paciente
        'usuarios.php' => [1], // Solo admin
        'turnos.php' => [1, 3, 4, 5], // Admin, Médico, Auxiliar, Recepcionista
        'servicios.php' => [1, 4, 5], // Admin, Auxiliar, Recepcionista
        'rol.php' => [1], // Solo admin
        'tipos_identificacion.php' => [1], // Solo admin
        'reportes.php' => [1], // Solo admin
    ];
    
    return isset($permissions[$page]) && in_array($role, $permissions[$page]);
}
