<?php
// /backend/subir_comprobante.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$cita_id = intval($_POST['cita_id'] ?? 0);
$cliente_id = $_SESSION['usuario_id'];

// Verificar que la cita pertenezca al cliente y esté en estado pendiente_anticipo
$stmt = $conn->prepare("SELECT id, residente_id, estado FROM citas WHERE id = ? AND cliente_id = ?");
$stmt->bind_param("ii", $cita_id, $cliente_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cita || $cita['estado'] != 'pendiente_anticipo') {
    header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?error=no_autorizado");
    exit;
}

$residente_id = $cita['residente_id'];

// Procesar la subida
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] === UPLOAD_ERR_OK) {
        $archivo = $_FILES['comprobante'];
        $tipo = $archivo['type'];
        $tmp_name = $archivo['tmp_name'];
        $size = $archivo['size'];

        $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($tipo, $permitidos)) {
            $error = "Tipo de archivo no permitido. Solo JPG, PNG, GIF o PDF.";
        } elseif ($size > $max_size) {
            $error = "El archivo excede el tamaño máximo de 5MB.";
        } else {
            $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
            $nombre_unico = 'comprobante_' . $cita_id . '_' . time() . '.' . $extension;
            $ruta_destino = UPLOAD_PATH . 'comprobantes/' . $nombre_unico;
            $ruta_bd = 'comprobantes/' . $nombre_unico;

            // Crear carpeta si no existe
            if (!is_dir(UPLOAD_PATH . 'comprobantes/')) {
                mkdir(UPLOAD_PATH . 'comprobantes/', 0777, true);
            }

            if (move_uploaded_file($tmp_name, $ruta_destino)) {
                // Insertar en comprobantes_pago
                $stmt_insert = $conn->prepare("INSERT INTO comprobantes_pago (cita_id, nombre_archivo) VALUES (?, ?)");
                $stmt_insert->bind_param("is", $cita_id, $ruta_bd);
                if ($stmt_insert->execute()) {
                    // NOTIFICACIÓN AL RESIDENTE: Verificar que no se haya enviado ya una similar recientemente
                    $mensaje_notif = "El cliente ha subido un comprobante para la cita #$cita_id. Revísalo para confirmar.";
                    $enlace = BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id";

                    // Verificar si ya existe una notificación similar en las últimas 24 horas
                    $stmt_check = $conn->prepare("SELECT id FROM notificaciones WHERE usuario_id = ? AND mensaje = ? AND fecha > DATE_SUB(NOW(), INTERVAL 1 DAY)");
                    $stmt_check->bind_param("is", $residente_id, $mensaje_notif);
                    $stmt_check->execute();
                    $stmt_check->store_result();
                    if ($stmt_check->num_rows == 0) {
                        $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
                        $stmt_notif->bind_param("iss", $residente_id, $mensaje_notif, $enlace);
                        $stmt_notif->execute();
                        $stmt_notif->close();
                    }
                    $stmt_check->close();

                    header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?mensaje=comprobante_subido");
                    exit;
                } else {
                    $error = "Error al guardar en la base de datos.";
                }
                $stmt_insert->close();
            } else {
                $error = "Error al mover el archivo.";
            }
        }
    } else {
        $error = "Debes seleccionar un archivo.";
    }

    // Si hay error, redirigir al detalle de la cita con el mensaje
    header("Location: " . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id&error=" . urlencode($error));
    exit;
} else {
    // Si no es POST, redirigir
    header("Location: " . BASE_URL . "/app/cliente/mis_citas.php");
    exit;
}
?>