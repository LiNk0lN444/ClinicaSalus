<?php
// medico_perfil.controller.php - Controlador para actualizar perfil del médico

session_start();

// Verificar que el usuario esté logueado y sea médico
if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../view/login.php?error=no_autenticado");
    exit();
}

if ((int)$_SESSION['usuario_rol'] !== 3) {
    header("Location: ../view/index.php?error=acceso_denegado");
    exit();
}

require_once "../coneccion/conexion.php";

$cod_med = (int)$_SESSION['cod_usu'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        // Sanear los datos de campos que existen en la base de datos
        $nom_usu = isset($_POST['nom_usu']) ? trim($_POST['nom_usu']) : '';
        $ape_usu = isset($_POST['ape_usu']) ? trim($_POST['ape_usu']) : '';
        $fech_nac_usu = isset($_POST['fech_nac_usu']) ? trim($_POST['fech_nac_usu']) : '';
        $gen_usu = isset($_POST['gen_usu']) ? trim($_POST['gen_usu']) : '';
        $tel_usu = isset($_POST['tel_usu']) ? trim($_POST['tel_usu']) : null; // NULL para campos opcionales no enviados
        $ema_usu = isset($_POST['ema_usu']) ? trim($_POST['ema_usu']) : '';

        // Campos opcionales adicionales (si existen)
        $telefono_trabajo = isset($_POST['telefono_trabajo']) && !empty(trim($_POST['telefono_trabajo'])) ? trim($_POST['telefono_trabajo']) : null;
        $email_trabajo = isset($_POST['email_trabajo']) && !empty(trim($_POST['email_trabajo'])) ? trim($_POST['email_trabajo']) : null;
        $notas_perfil = isset($_POST['notas_perfil']) && !empty(trim($_POST['notas_perfil'])) ? trim($_POST['notas_perfil']) : null;

        // Validación básica
        $errores = [];

        if (empty($nom_usu)) {
            $errores[] = 'El nombre es obligatorio';
        }

        if (empty($ape_usu)) {
            $errores[] = 'Los apellidos son obligatorios';
        }

        if (empty($fech_nac_usu)) {
            $errores[] = 'La fecha de nacimiento es obligatoria';
        } elseif (!strtotime($fech_nac_usu)) {
            $errores[] = 'Fecha de nacimiento inválida';
        }

        if (empty($gen_usu)) {
            $errores[] = 'El género es obligatorio';
        }

        if (empty($ema_usu)) {
            $errores[] = 'El correo electrónico es obligatorio';
        } elseif (!filter_var($ema_usu, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no es válido';
        }

        if (empty($errores)) {
            try {
                $conn = conectarBD();

                // Actualizar los campos permitidos que existen en la tabla usuario
                $sql_update = "
                    UPDATE usuario
                    SET nom_usu = ?,
                        ape_usu = ?,
                        fechaNa_usu = ?,
                        gen_usu = ?,
                        tel_usu = ?,
                        cor_usu = ?
                    WHERE cod_usu = ? AND cod_rol = 3
                ";

                $stmt = $conn->prepare($sql_update);
                $stmt->bind_param("ssssssi", $nom_usu, $ape_usu, $fech_nac_usu, $gen_usu, $tel_usu, $ema_usu, $cod_med);

                if ($stmt->execute()) {
                    // Actualizar las notas adicionales en la sesión (pueden expandirse a campos de BD más tarde)
                    if ($telefono_trabajo) $_SESSION['telefono_trabajo'] = $telefono_trabajo;
                    if ($email_trabajo) $_SESSION['email_trabajo'] = $email_trabajo;
                    if ($notas_perfil) $_SESSION['notas_perfil'] = $notas_perfil;

                    // Actualizar la sesión con el nuevo nombre
                    $_SESSION['usuario_nombre'] = $nom_usu . ' ' . $ape_usu;

                    // Redirigir con mensaje de éxito
                    header("Location: ../view/gestion/medico_perfil.php?mensaje=información_actualizada_exitosamente");
                    exit();
                } else {
                    header("Location: ../view/gestion/medico_perfil.php?error=no_se_pudo_actualizar_la_información");
                    exit();
                }

                $stmt->close();
                $conn->close();

            } catch (Exception $e) {
                error_log("Error al actualizar perfil del médico: " . $e->getMessage());
                header("Location: ../view/gestion/medico_perfil.php?error=error_interno_del_servidor");
                exit();
            }
        } else {
            // Hay errores de validación
            $error_msg = implode(', ', $errores);
            header("Location: ../view/gestion/medico_perfil.php?error=" . urlencode($error_msg));
            exit();
        }
    }
} else {
    // Método no permitido
    header("Location: ../view/gestion/medico_perfil.php?error=método_no_permitido");
    exit();
}
?>
