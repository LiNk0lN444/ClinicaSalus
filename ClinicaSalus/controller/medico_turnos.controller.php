<?php
session_start();

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar que sea una petición AJAX
    $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    if ($isAjax) {
        header('Content-Type: application/json');

        // Verificar sesión
        if (!isset($_SESSION['cod_usu'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Sesión no válida']);
            exit();
        }

        $cod_med = $_SESSION['cod_usu'];

        // Incluir archivos necesarios
        require_once "../model/TurnoMedico.php";

        // Obtener ID del turno y acción
        $cod_tur = $_POST['cod_tur'] ?? null;
        $accion = $_POST['accion'] ?? 'detalles'; // por defecto detalles

        if (!$cod_tur) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de turno requerido']);
            exit();
        }

        try {
            $turnoMedicoModel = new TurnoMedico();

            if ($accion === 'detalles') {
                // Obtener detalles
                $detalles = $turnoMedicoModel->obtenerDetallesTurno($cod_tur, $cod_med);

                if ($detalles) {
                    // Calcular edad del paciente
                    $fecha_nac = new DateTime($detalles->fecha_nacimiento_paciente);
                    $hoy = new DateTime();
                    $edad = $hoy->diff($fecha_nac)->y;

                    // Formatear fecha
                    $fecha_formateada = date('d/m/Y', strtotime($detalles->fecha_tur));
                    $hora_formateada = date('H:i', strtotime($detalles->hora_tur));

                    // Preparar respuesta
                    $response = [
                        'success' => true,
                        'detalles' => [
                            'id_turno' => $detalles->cod_tur,
                            'fecha' => $fecha_formateada,
                            'hora' => $hora_formateada,
                            'estado' => $detalles->estado_tur ?? 'No especificado',
                            'paciente' => [
                                'id' => $detalles->cod_usu,
                                'nombre' => $detalles->nombre_paciente . ' ' . $detalles->apellido_paciente,
                                'identificacion' => $detalles->identificacion_paciente,
                                'edad' => $edad . ' años',
                                'genero' => $detalles->genero_paciente ?? 'No especificado',
                                'telefono' => $detalles->telefono_paciente ?? 'No registrado',
                                'email' => $detalles->email_paciente ?? 'No registrado'
                            ],
                            'medico' => [
                                'nombre' => $detalles->nombre_medico . ' ' . $detalles->apellido_medico
                            ],
                            'servicio' => [
                                'nombre' => $detalles->nombre_servicio,
                                'descripcion' => $detalles->descripcion_servicio ?? 'Sin descripción',
                                'modalidad' => $detalles->modalidad_servicio ?? 'No especificada',
                                'especialidad' => $detalles->nombre_servicio,
                                'sede' => 'Clínica Salus - Sede Principal'
                            ]
                        ]
                    ];

                    echo json_encode($response);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Turno no encontrado o no autorizado']);
                }
            } elseif ($accion === 'cancelar') {
                // Cancelar turno
                $cancelado = $turnoMedicoModel->cancelarTurno($cod_tur, $cod_med);

                if ($cancelado) {
                    echo json_encode(['success' => true, 'message' => 'Turno cancelado exitosamente']);
                } else {
                    echo json_encode(['error' => 'No se pudo cancelar el turno']);
                }
            } elseif ($accion === 'completar') {
                // Completar turno
                $completado = $turnoMedicoModel->completarTurno($cod_tur, $cod_med);

                if ($completado) {
                    echo json_encode(['success' => true, 'message' => 'Turno marcado como completado exitosamente']);
                } else {
                    echo json_encode(['error' => 'No se pudo completar el turno']);
                }
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Acción no válida']);
            }

        } catch (Exception $e) {
            error_log("Error en controller médico turnos: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error interno del servidor']);
        }

        exit();
    }
}

// Si no es una petición AJAX POST, retornar error
http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
exit();
?>
