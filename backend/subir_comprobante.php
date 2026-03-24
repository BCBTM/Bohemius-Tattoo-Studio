<?php
// /backend/subir_comprobante.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/email_helper.php'; // Para enviar correos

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

// Verificar si ya subió un comprobante (opcional: permitir solo uno)
$stmt_check = $conn->prepare("SELECT id FROM comprobantes_pago WHERE cita_id = ?");
$stmt_check->bind_param("i", $cita_id);
$stmt_check->execute();
$stmt_check->store_result();
$ya_subio = $stmt_check->num_rows > 0;
$stmt_check->close();

if ($ya_subio) {
    header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?mensaje=ya_subido");
    exit;
}

// Procesar la subida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['comprobante'])) {
    $archivo = $_FILES['comprobante'];
    $error = $archivo['error'];

    if ($error !== UPLOAD_ERR_OK) {
        $error_msg = "Error al subir el archivo. Código: $error";
        header("Location: " . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id&error=" . urlencode($error_msg));
        exit;
    }

    $tipo = $archivo['type'];
    $tmp_name = $archivo['tmp_name'];
    $size = $archivo['size'];

    $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($tipo, $permitidos)) {
        $error_msg = "Tipo de archivo no permitido. Solo JPG, PNG, GIF o PDF.";
        header("Location: " . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id&error=" . urlencode($error_msg));
        exit;
    }

    if ($size > $max_size) {
        $error_msg = "El archivo excede el tamaño máximo de 5MB.";
        header("Location: " . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id&error=" . urlencode($error_msg));
        exit;
    }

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
            // ========== ENVIAR NOTIFICACIONES ==========
            
            // 2. Obtener fecha y hora de la cita para el email
            $stmt_fecha = $conn->prepare("SELECT fecha_deseada, hora_deseada FROM citas WHERE id = ?");
            $stmt_fecha->bind_param("i", $cita_id);
            $stmt_fecha->execute();
            $fecha_cita = $stmt_fecha->get_result()->fetch_assoc();
            $stmt_fecha->close();

            $fecha_deseada = $fecha_cita['fecha_deseada'];
            $hora_deseada = $fecha_cita['hora_deseada'];
            $fecha_formateada = date('d/m/Y', strtotime($fecha_deseada));
            $hora_formateada = substr($hora_deseada, 0, 5);

            // 1. Notificación in-app al residente
            $mensaje_notif = "El cliente ha subido un comprobante para la cita del día $fecha_formateada. Revísalo para confirmar.";
            $enlace = BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id";
            $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
            $stmt_notif->bind_param("iss", $residente_id, $mensaje_notif, $enlace);
            $stmt_notif->execute();
            $stmt_notif->close();

            // 3. Email al residente
            // Obtener email del residente
            $stmt_res = $conn->prepare("SELECT u.email FROM residentes r JOIN usuarios u ON r.usuario_id = u.id WHERE r.id = ?");
            $stmt_res->bind_param("i", $residente_id);
            $stmt_res->execute();
            $res = $stmt_res->get_result()->fetch_assoc();
            $email_residente = $res['email'];
            $stmt_res->close();

            $asunto = "Nuevo comprobante de pago subido";
            $cuerpo = "<h2>Bohemius Tattoo Studio</h2>
                       <p>El cliente ha subido el comprobante de pago para la cita del día <strong>$fecha_formateada</strong> a las <strong>$hora_formateada</strong>.</p>
                       <p><a href='" . BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id'>Ver detalles de la cita</a></p>";
            send_email($email_residente, $asunto, $cuerpo);

            // Redirigir al cliente con éxito
            header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?mensaje=comprobante_subido");
            exit;
        } else {
            $error_msg = "Error al guardar en la base de datos.";
            header("Location: " . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id&error=" . urlencode($error_msg));
            exit;
        }
        $stmt_insert->close();
    } else {
        $error_msg = "Error al mover el archivo subido.";
        header("Location: " . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id&error=" . urlencode($error_msg));
        exit;
    }
} else {
    // Si no es POST, redirigir a mis citas
    header("Location: " . BASE_URL . "/app/cliente/mis_citas.php");
    exit;
}
?>