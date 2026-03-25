<?php
// /backend/procesar_cita.php
require_once __DIR__ . '/../config.php';
session_start();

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
    $promocion_id = !empty($_POST['promocion_id']) ? intval($_POST['promocion_id']) : null;

    // Validar fecha
    if (strtotime($fecha_deseada) < strtotime(date('Y-m-d'))) {
        $error = "La fecha no puede ser en el pasado.";
        redirectWithError($servicio, $error, $_POST);
    }

    // Verificar disponibilidad del horario (mismo residente, misma fecha, misma hora exacta)
    // Nota: en tu versión actual solo comparas hora exacta, no usas duración de 40 min.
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
            $error = "Lo sentimos, ese horario ya está ocupado. Por favor elige otra fecha u hora.";
            redirectWithError($servicio, $error, $_POST);
        }
        $stmt_check->close();
    }

    // Iniciar transacción
    $conn->begin_transaction();

    try {
        if ($servicio == 'tatuaje') {
            $medida_id = intval($_POST['medida_id']);
            $zona_id = intval($_POST['zona_id']);
            $dificultad_id = intval($_POST['dificultad_id']);

            $stmt = $conn->prepare("INSERT INTO citas 
                (cliente_id, residente_id, servicio_id, disenio_disponible_id, fecha_deseada, hora_deseada, descripcion, estado,
                 medida_tatuaje_id, zona_tatuaje_id, dificultad_tatuaje_id, promocion_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente', ?, ?, ?, ?)");
            $servicio_id = 1;
            $stmt->bind_param("iiiisssiiii", 
                $cliente_id, $residente_id, $servicio_id, $diseno_id, 
                $fecha_deseada, $hora_deseada, $descripcion,
                $medida_id, $zona_id, $dificultad_id, $promocion_id);
        }
        elseif ($servicio == 'perforacion') {
            $zona_perf_id = intval($_POST['zona_perforacion_id']);
            $material_id = intval($_POST['material_id']);

            $stmt = $conn->prepare("INSERT INTO citas 
                (cliente_id, residente_id, servicio_id, disenio_disponible_id, fecha_deseada, hora_deseada, descripcion, estado,
                 zona_perforacion_id, material_perforacion_id, promocion_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente', ?, ?, ?)");
            $servicio_id = 2;
            $stmt->bind_param("iiiisssiii", 
                $cliente_id, $residente_id, $servicio_id, $diseno_id, 
                $fecha_deseada, $hora_deseada, $descripcion,
                $zona_perf_id, $material_id, $promocion_id);
        }
        else {
            throw new Exception("Servicio no válido");
        }

        if (!$stmt->execute()) {
            throw new Exception("Error al guardar cita: " . $stmt->error);
        }

        $cita_id = $stmt->insert_id;
        $stmt->close();

        // ========== CALCULAR DESCUENTO (si se eligió promoción) ==========
        if ($promocion_id) {
            $stmt_promo = $conn->prepare("SELECT nombre FROM promociones WHERE id = ?");
            $stmt_promo->bind_param("i", $promocion_id);
            $stmt_promo->execute();
            $promo = $stmt_promo->get_result()->fetch_assoc();
            $stmt_promo->close();

            if ($promo && $promo['nombre'] == 'Tarjeta de Cliente Frecuente') {
                // Contar citas completadas o confirmadas del cliente (no incluye la actual)
                $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE cliente_id = ? AND estado IN ('completada', 'confirmada')");
                $stmt_count->bind_param("i", $cliente_id);
                $stmt_count->execute();
                $count = $stmt_count->get_result()->fetch_assoc()['total'];
                $discount = min(floor($count * 10), 50);
                if ($discount > 0) {
                    $stmt_update = $conn->prepare("UPDATE citas SET descuento = ? WHERE id = ?");
                    $stmt_update->bind_param("ii", $discount, $cita_id);
                    $stmt_update->execute();
                    $stmt_update->close();
                }
                $stmt_count->close();
            }
        }

        if ($discount > 0) {
            $stmt_update = $conn->prepare("UPDATE citas SET descuento = ? WHERE id = ?");
            $stmt_update->bind_param("ii", $discount, $cita_id);
            $stmt_update->execute();
            echo "Descuento actualizado a $discount para cita $cita_id<br>";
        } else {
            echo "No se aplicó descuento para cita $cita_id<br>";
        }
        exit;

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

        // Notificar al residente (opcional – ya lo tienes en otra parte, pero si quieres mantenerlo)
        // Si no lo tienes, puedes añadir aquí la notificación in-app y email.

        header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?mensaje=ok");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error al procesar la cita: " . $e->getMessage();
        redirectWithError($servicio, $error, $_POST);
    }
} else {
    header("Location: " . BASE_URL . "/app/cliente/nueva_cita.php");
    exit;
}

// Función para redirigir con error y datos del formulario
function redirectWithError($servicio, $error, $postData) {
    $url = BASE_URL . "/app/cliente/nueva_cita.php?servicio=" . $servicio . "&error=" . urlencode($error);
    // Pasar todos los campos necesarios para rellenar el formulario
    foreach ($postData as $key => $value) {
        if ($key != 'accion' && $key != 'servicio') {
            $url .= "&" . $key . "=" . urlencode($value);
        }
    }
    header("Location: " . $url);
    exit;
}
?>