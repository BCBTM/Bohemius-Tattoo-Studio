<?php
// /backend/procesar_cita.php
require_once __DIR__ . '/../config.php';
session_start();

// Solo clientes logueados
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$cliente_id = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servicio = $_POST['servicio'];
    $residente_id = !empty($_POST['residente_id']) ? intval($_POST['residente_id']) : null;
    $diseno_id = !empty($_POST['diseno_id']) ? intval($_POST['diseno_id']) : null;
    $fecha_deseada = $_POST['fecha_deseada'];
    $hora_deseada = !empty($_POST['hora_deseada']) ? $_POST['hora_deseada'] : null;
    $descripcion = trim($_POST['descripcion'] ?? '');

    // --- NUEVO: Verificar disponibilidad del horario ---
    if ($residente_id && $fecha_deseada && $hora_deseada) {
        $stmt_check = $conn->prepare("SELECT id FROM citas 
                                       WHERE residente_id = ? 
                                       AND fecha_deseada = ? 
                                       AND hora_deseada = ? 
                                       AND estado IN ('pendiente_anticipo', 'confirmada', 'completada')");
        $stmt_check->bind_param("iss", $residente_id, $fecha_deseada, $hora_deseada);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            // Horario ocupado: redirigir al formulario con mensaje de error y datos previos
            $error = "Lo sentimos, ese horario ya está ocupado. Por favor elige otra fecha u hora.";
            // Guardar datos en sesión para mostrarlos en el formulario
            $_SESSION['cita_datos'] = $_POST;
            $_SESSION['cita_error'] = $error;
            // Redirigir según el servicio
            if ($servicio == 'tatuaje') {
                header("Location: " . BASE_URL . "/app/cliente/cita_tatuaje.php?error=ocupado");
            } elseif ($servicio == 'perforacion') {
                header("Location: " . BASE_URL . "/app/cliente/cita_perforacion.php?error=ocupado");
            } else {
                header("Location: " . BASE_URL . "/app/cliente/nueva_cita.php?error=ocupado");
            }
            exit;
        }
        $stmt_check->close();
    }
    // --- Fin validación ---

    // Validar fecha (que no sea pasada)
    if (strtotime($fecha_deseada) < strtotime(date('Y-m-d'))) {
        $_SESSION['cita_error'] = "La fecha no puede ser en el pasado.";
        $_SESSION['cita_datos'] = $_POST;
        header("Location: " . BASE_URL . "/app/cliente/nueva_cita.php?error=fecha");
        exit;
    }

    $conn->begin_transaction();

    try {
        if ($servicio == 'tatuaje') {
            $medida_id = intval($_POST['medida_id']);
            $zona_id = intval($_POST['zona_id']);
            $dificultad_id = intval($_POST['dificultad_id']);
            $servicio_id = 1;

            $stmt = $conn->prepare("INSERT INTO citas 
                (cliente_id, residente_id, servicio_id, disenio_disponible_id, fecha_deseada, hora_deseada, descripcion, estado,
                 medida_tatuaje_id, zona_tatuaje_id, dificultad_tatuaje_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente', ?, ?, ?)");
            $stmt->bind_param("iiiisssiii", $cliente_id, $residente_id, $servicio_id, $diseno_id, $fecha_deseada, $hora_deseada, $descripcion, $medida_id, $zona_id, $dificultad_id);
        }
        elseif ($servicio == 'perforacion') {
            $zona_perf_id = intval($_POST['zona_perforacion_id']);
            $material_id = intval($_POST['material_id']);
            $servicio_id = 2;

            $stmt = $conn->prepare("INSERT INTO citas 
                (cliente_id, residente_id, servicio_id, disenio_disponible_id, fecha_deseada, hora_deseada, descripcion, estado,
                 zona_perforacion_id, material_perforacion_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente', ?, ?)");
            $stmt->bind_param("iiiissssii", $cliente_id, $residente_id, $servicio_id, $diseno_id, $fecha_deseada, $hora_deseada, $descripcion, $zona_perf_id, $material_id);
        }
        elseif ($servicio == 'promocion') {
            $promocion_id = intval($_POST['promocion_id']);
            $servicio_id = 3;

            $stmt = $conn->prepare("INSERT INTO citas 
                (cliente_id, residente_id, servicio_id, promocion_id, fecha_deseada, hora_deseada, descripcion, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente')");
            $stmt->bind_param("iiiisss", $cliente_id, $residente_id, $servicio_id, $promocion_id, $fecha_deseada, $hora_deseada, $descripcion);
        }

        if (!$stmt->execute()) {
            throw new Exception("Error al guardar cita: " . $stmt->error);
        }

        $cita_id = $stmt->insert_id;
        $stmt->close();

        // Procesar archivos adjuntos
        if (!empty($_FILES['archivos']['name'][0])) {
            $archivos = $_FILES['archivos'];
            $total = count($archivos['name']);
            $max_archivos = 5;
            $contador = 0;
            for ($i = 0; $i < $total && $contador < $max_archivos; $i++) {
                if ($archivos['error'][$i] === UPLOAD_ERR_OK) {
                    $extension = pathinfo($archivos['name'][$i], PATHINFO_EXTENSION);
                    $nombre_unico = 'cita_' . $cita_id . '_' . time() . '_' . $i . '.' . $extension;
                    $ruta_destino = UPLOAD_PATH . 'citas/' . $nombre_unico;
                    $ruta_bd = 'citas/' . $nombre_unico;

                    if (move_uploaded_file($archivos['tmp_name'][$i], $ruta_destino)) {
                        $stmt_img = $conn->prepare("INSERT INTO archivos_cita (cita_id, nombre_archivo, tipo_archivo) VALUES (?, ?, ?)");
                        $tipo = $archivos['type'][$i];
                        $stmt_img->bind_param("iss", $cita_id, $ruta_bd, $tipo);
                        $stmt_img->execute();
                        $stmt_img->close();
                        $contador++;
                    }
                }
            }
        }

        $conn->commit();

        // Limpiar datos de sesión
        unset($_SESSION['cita_datos']);
        unset($_SESSION['cita_error']);

        header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?mensaje=ok");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        die("Error al procesar la cita: " . $e->getMessage());
    }
} else {
    header("Location: " . BASE_URL . "/app/cliente/nueva_cita.php");
    exit;
}
?>