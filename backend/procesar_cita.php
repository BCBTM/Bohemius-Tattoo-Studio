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

    // Verificar disponibilidad (hora exacta)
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
        // LOG para depurar
        file_put_contents(__DIR__ . '/debug.log', "Iniciando cálculo de descuento para cita ID $cita_id, promocion_id: $promocion_id\n", FILE_APPEND);

        // ========== CALCULAR DESCUENTO ==========
        file_put_contents(__DIR__ . '/debug.log', "=== Inicio descuento para cita #$cita_id, promocion_id=$promocion_id ===\n", FILE_APPEND);

        if ($promocion_id) {
            file_put_contents(__DIR__ . '/debug.log', "Promoción ID recibido: $promocion_id\n", FILE_APPEND);
            $stmt_promo = $conn->prepare("SELECT nombre FROM promociones WHERE id = ?");
            $stmt_promo->bind_param("i", $promocion_id);
            $stmt_promo->execute();
            $promo = $stmt_promo->get_result()->fetch_assoc();
            $stmt_promo->close();
            file_put_contents(__DIR__ . '/debug.log', "Nombre de promoción obtenido: " . ($promo['nombre'] ?? 'NULL') . "\n", FILE_APPEND);

            if ($promo && $promo['nombre'] == 'Tarjeta Frecuente') {
                file_put_contents(__DIR__ . '/debug.log', "Promoción válida, contando citas previas del cliente $cliente_id\n", FILE_APPEND);
                $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE cliente_id = ? AND estado IN ('completada', 'confirmada')");
                $stmt_count->bind_param("i", $cliente_id);
                $stmt_count->execute();
                $count = $stmt_count->get_result()->fetch_assoc()['total'];
                file_put_contents(__DIR__ . '/debug.log', "Citas previas completadas/confirmadas: $count\n", FILE_APPEND);
                $discount = min(floor($count * 10), 50);
                file_put_contents(__DIR__ . '/debug.log', "Descuento calculado: $discount\n", FILE_APPEND);
                if ($discount > 0) {
                    $stmt_update = $conn->prepare("UPDATE citas SET descuento = ? WHERE id = ?");
                    $stmt_update->bind_param("ii", $discount, $cita_id);
                    if ($stmt_update->execute()) {
                        file_put_contents(__DIR__ . '/debug.log', "✅ Descuento $discount guardado para cita $cita_id\n", FILE_APPEND);
                    } else {
                        file_put_contents(__DIR__ . '/debug.log', "❌ Error al guardar descuento: " . $stmt_update->error . "\n", FILE_APPEND);
                    }
                    $stmt_update->close();
                } else {
                    file_put_contents(__DIR__ . '/debug.log', "Descuento es 0, no se guarda.\n", FILE_APPEND);
                }
                $stmt_count->close();
            } else {
                file_put_contents(__DIR__ . '/debug.log', "Promoción no es 'Tarjeta de Cliente Frecuente' o no existe.\n", FILE_APPEND);
            }
        } else {
            file_put_contents(__DIR__ . '/debug.log', "No hay promocion_id, descuento no aplica.\n", FILE_APPEND);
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

                    // Depuración
                    echo "Intentando guardar en: " . $ruta_destino . "<br>";
                    echo "Tmp name: " . $archivos['tmp_name'][$i] . "<br>";

                    if (move_uploaded_file($archivos['tmp_name'][$i], $ruta_destino)) {
                        echo "Archivo movido correctamente.<br>";
                        $stmt_img = $conn->prepare("INSERT INTO archivos_cita (cita_id, nombre_archivo, tipo_archivo) VALUES (?, ?, ?)");
                        $tipo = $archivos['type'][$i];
                        $stmt_img->bind_param("iss", $cita_id, $ruta_bd, $tipo);
                        $stmt_img->execute();
                        $stmt_img->close();
                        $contador++;
                    } else {
                        echo "Error al mover archivo: " . $archivos['error'][$i] . "<br>";
                    }
                }
            }
            exit; // Para ver la salida antes de redirigir
        }

        $conn->commit();

        // Notificación al residente (opcional, puedes mantener la que ya tenías)
        // Aquí puedes llamar a tu función de notificación in-app y email si lo deseas.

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

function redirectWithError($servicio, $error, $postData) {
    $url = BASE_URL . "/app/cliente/nueva_cita.php?servicio=" . $servicio . "&error=" . urlencode($error);
    foreach ($postData as $key => $value) {
        if ($key != 'accion' && $key != 'servicio') {
            $url .= "&" . $key . "=" . urlencode($value);
        }
    }
    header("Location: " . $url);
    exit;
}
?>