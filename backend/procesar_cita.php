<?php
// /backend/procesar_cita.php
require_once __DIR__ . '/../config.php';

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

    // Validar fecha
    if (strtotime($fecha_deseada) < strtotime(date('Y-m-d'))) {
        $error = "La fecha no puede ser en el pasado.";
        // Redirigir con error y datos
        redirectWithError($servicio, $error, $_POST);
    }

    // Validar que la hora esté entre 10:00 y 22:00
    if ($hora_deseada) {
        $hora_int = intval(substr($hora_deseada, 0, 2));
        if ($hora_int < 10 || $hora_int >= 22) {
            $error = "El horario de atención es de 10:00 a 22:00. Por favor elige una hora válida.";
            redirectWithError($servicio, $error, $_POST);
        }
    }

    // Verificar disponibilidad del horario (mismo residente, misma fecha, misma hora exacta)
    if ($residente_id && $fecha_deseada && $hora_deseada) {
        $stmt_check = $conn->prepare("SELECT id FROM citas 
                                    WHERE residente_id = ? 
                                    AND fecha_deseada = ? 
                                    AND hora_deseada = ? 
                                    AND estado IN ('pendiente_anticipo', 'confirmada')");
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
                 medida_tatuaje_id, zona_tatuaje_id, dificultad_tatuaje_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente', ?, ?, ?)");
            $servicio_id = 1;
            $stmt->bind_param("iiiisssiii", $cliente_id, $residente_id, $servicio_id, $diseno_id, $fecha_deseada, $hora_deseada, $descripcion, $medida_id, $zona_id, $dificultad_id);
        }
        elseif ($servicio == 'perforacion') {
            $zona_perf_id = intval($_POST['zona_perforacion_id']);
            $material_id = intval($_POST['material_id']);

            $stmt = $conn->prepare("INSERT INTO citas 
                (cliente_id, residente_id, servicio_id, disenio_disponible_id, fecha_deseada, hora_deseada, descripcion, estado,
                 zona_perforacion_id, material_perforacion_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente', ?, ?)");
            $servicio_id = 2;
            $stmt->bind_param("iiiisssii", $cliente_id, $residente_id, $servicio_id, $diseno_id, $fecha_deseada, $hora_deseada, $descripcion, $zona_perf_id, $material_id);
        }
        elseif ($servicio == 'promocion') {
            $promocion_id = intval($_POST['promocion_id']);
            $servicio_detalle = $_POST['servicio_detalle']; // 'tatuaje' o 'perforacion'

            // Campos comunes de la cita
            $stmt = $conn->prepare("INSERT INTO citas 
                (cliente_id, residente_id, servicio_id, promocion_id, fecha_deseada, hora_deseada, descripcion, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente_residente')");
            $servicio_id = 3; // ID de servicios para promociones
            $stmt->bind_param("iiiisss", $cliente_id, $residente_id, $servicio_id, $promocion_id, $fecha_deseada, $hora_deseada, $descripcion);
            $stmt->execute();
            $cita_id = $stmt->insert_id;
            $stmt->close();

            // Si se eligió tatuaje, guardar los campos correspondientes
            if ($servicio_detalle == 'tatuaje') {
                $medida_id = intval($_POST['medida_id'] ?? 0);
                $zona_id = intval($_POST['zona_id'] ?? 0);
                $dificultad_id = intval($_POST['dificultad_id'] ?? 0);
                if ($medida_id && $zona_id && $dificultad_id) {
                    $stmt_up = $conn->prepare("UPDATE citas SET medida_tatuaje_id = ?, zona_tatuaje_id = ?, dificultad_tatuaje_id = ? WHERE id = ?");
                    $stmt_up->bind_param("iiii", $medida_id, $zona_id, $dificultad_id, $cita_id);
                    $stmt_up->execute();
                    $stmt_up->close();
                }
            }
            elseif ($servicio_detalle == 'perforacion') {
                $zona_perf_id = intval($_POST['zona_perforacion_id'] ?? 0);
                $material_id = intval($_POST['material_id'] ?? 0);
                if ($zona_perf_id && $material_id) {
                    $stmt_up = $conn->prepare("UPDATE citas SET zona_perforacion_id = ?, material_perforacion_id = ? WHERE id = ?");
                    $stmt_up->bind_param("iii", $zona_perf_id, $material_id, $cita_id);
                    $stmt_up->execute();
                    $stmt_up->close();
                }
            }

            // Calcular descuento para Tarjeta de Cliente Frecuente
            $stmt_promo = $conn->prepare("SELECT nombre FROM promociones WHERE id = ?");
            $stmt_promo->bind_param("i", $promocion_id);
            $stmt_promo->execute();
            $promo = $stmt_promo->get_result()->fetch_assoc();
            $stmt_promo->close();
            if ($promo && $promo['nombre'] == 'Tarjeta de Cliente Frecuente') {
                $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE cliente_id = ? AND estado IN ('completada', 'confirmada')");
                $stmt_count->bind_param("i", $cliente_id);
                $stmt_count->execute();
                $count = $stmt_count->get_result()->fetch_assoc()['total'];
                $discount = min(floor($count * 10), 50);
                $stmt_update = $conn->prepare("UPDATE citas SET descuento = ? WHERE id = ?");
                $stmt_update->bind_param("ii", $discount, $cita_id);
                $stmt_update->execute();
                $stmt_update->close();
            }
        }

        if (!$stmt->execute()) {
            throw new Exception("Error al guardar cita: " . $stmt->error);
        }

        $cita_id = $stmt->insert_id;
        $stmt->close();

        // Calcular descuento para promoción "Tarjeta de Cliente Frecuente"
        if ($servicio == 'promocion') {
            $promo_id = intval($_POST['promocion_id']);
            // Obtener nombre de la promoción
            $stmt_promo = $conn->prepare("SELECT nombre FROM promociones WHERE id = ?");
            $stmt_promo->bind_param("i", $promo_id);
            $stmt_promo->execute();
            $promo = $stmt_promo->get_result()->fetch_assoc();
            $stmt_promo->close();

            if ($promo && $promo['nombre'] == 'Tarjeta de Cliente Frecuente') {
                // Contar citas completadas o confirmadas del cliente
                $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE cliente_id = ? AND estado IN ('completada', 'confirmada')");
                $stmt_count->bind_param("i", $cliente_id);
                $stmt_count->execute();
                $count = $stmt_count->get_result()->fetch_assoc()['total'];
                $discount = min(floor($count * 10), 50); // 10% por cita, máximo 50%
                // Guardar el descuento en la cita
                $stmt_update = $conn->prepare("UPDATE citas SET descuento = ? WHERE id = ?");
                $stmt_update->bind_param("ii", $discount, $cita_id);
                $stmt_update->execute();
                $stmt_update->close();
                $stmt_count->close();
            }
        }

        // Notificar al residente (si tiene residente asignado)
        if ($residente_id) {
            // Obtener usuario_id del residente
            $stmt_res = $conn->prepare("SELECT usuario_id FROM residentes WHERE id = ?");
            $stmt_res->bind_param("i", $residente_id);
            $stmt_res->execute();
            $res_user = $stmt_res->get_result()->fetch_assoc();
            $stmt_res->close();
            if ($res_user) {
                $usuario_residente = $res_user['usuario_id'];
                $mensaje_notif = "Tienes una nueva solicitud de cita. Revísala para aceptar o rechazar.";
                $enlace = BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id";
                $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
                $stmt_notif->bind_param("iss", $usuario_residente, $mensaje_notif, $enlace);
                if (!$stmt_notif->execute()) {
                    // Si falla, lo registramos en un log (puedes usar error_log)
                    error_log("Error al insertar notificación para residente: " . $stmt_notif->error);
                }
                $stmt_notif->close();
            } else {
                error_log("No se encontró usuario_id para residente_id: $residente_id");
            }
        }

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
        // Obtener email del residente
        $stmt_res = $conn->prepare("SELECT u.email, u.nombre FROM residentes r JOIN usuarios u ON r.usuario_id = u.id WHERE r.id = ?");
        $stmt_res->bind_param("i", $residente_id);
        $stmt_res->execute();
        $res = $stmt_res->get_result()->fetch_assoc();
        $email_residente = $res['email'];
        $nombre_residente = $res['nombre'];
        $stmt_res->close();

        require_once __DIR__ . '/email_helper.php';
        $fecha_formateada = date('d/m/Y', strtotime($fecha_deseada));
        $hora_formateada = substr($hora_deseada, 0, 5); // solo HH:MM
        $asunto = "Nueva solicitud de cita";
        $cuerpo = "<h2>Hola $nombre_residente</h2>
                <p>Un cliente ha solicitado una cita para el día $fecha_formateada a las $hora_formateada.</p>
                <p><a href='" . BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id'>Revisar solicitud</a></p>";
        send_email($email_residente, $asunto, $cuerpo);

        $conn->commit();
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