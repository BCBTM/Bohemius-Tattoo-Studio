<?php
// /backend/procesar_estado_cita.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$cita_id = intval($_POST['cita_id']);
$accion = $_POST['accion'];

// Obtener residente_id del usuario logueado
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$residente = $stmt->get_result()->fetch_assoc();
$residente_id = $residente['id'];
$stmt->close();

// Obtener la cita y su cliente_id, residente_id y disenio_disponible_id
$stmt = $conn->prepare("SELECT id, cliente_id, disenio_disponible_id FROM citas WHERE id = ? AND residente_id = ?");
$stmt->bind_param("ii", $cita_id, $residente_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
if (!$cita) {
    die("No tienes permiso para modificar esta cita.");
}
$cliente_id = $cita['cliente_id'];
$disenio_id = $cita['disenio_disponible_id'];
$stmt->close();

$mensaje = '';

// Ejecutar acción
if ($accion == 'aceptar') {
    $precio = floatval($_POST['precio_estimado']);
    $stmt = $conn->prepare("UPDATE citas SET estado = 'pendiente_anticipo', precio_estimado = ? WHERE id = ?");
    $stmt->bind_param("di", $precio, $cita_id);
    $stmt->execute();
    $mensaje = "Cita aceptada, esperando anticipo.";

    $notif_msg = "Tu cita ha sido aceptada. Por favor, sube el comprobante de anticipo.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

} elseif ($accion == 'rechazar') {
    $stmt = $conn->prepare("UPDATE citas SET estado = 'rechazada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $mensaje = "Cita rechazada.";

    $notif_msg = "Tu cita ha sido rechazada. Puedes contactar al residente para más detalles.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

} elseif ($accion == 'confirmar') {
    // Actualizar estado de la cita a confirmada
    $stmt = $conn->prepare("UPDATE citas SET estado = 'confirmada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $stmt->close();
    $mensaje = "Cita confirmada (anticipo recibido).";

    // Si la cita está asociada a un diseño disponible, marcarlo como inactivo
    if ($disenio_id) {
        $stmt_up = $conn->prepare("UPDATE trabajos SET activo = 0 WHERE id = ?");
        $stmt_up->bind_param("i", $disenio_id);
        $stmt_up->execute();
        $stmt_up->close();
    }

    $notif_msg = "¡Tu cita ha sido confirmada! Esperamos verte pronto.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

} elseif ($accion == 'completar') {
    $stmt = $conn->prepare("UPDATE citas SET estado = 'completada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $mensaje = "Cita marcada como completada.";

    $notif_msg = "Tu cita ha sido completada. ¡Gracias por confiar en nosotros!";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();
}

header("Location: " . BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id&mensaje=" . urlencode($mensaje));
exit;
?>