<?php
// /backend/procesar_estado_cita.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/email_helper.php'; // Asegúrate de tener este archivo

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

// Obtener datos de la cita (incluyendo fecha, hora, y diseño asociado)
$stmt = $conn->prepare("SELECT id, cliente_id, disenio_disponible_id, fecha_deseada, hora_deseada FROM citas WHERE id = ? AND residente_id = ?");
$stmt->bind_param("ii", $cita_id, $residente_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
if (!$cita) {
    die("No tienes permiso para modificar esta cita.");
}
$cliente_id = $cita['cliente_id'];
$disenio_id = $cita['disenio_disponible_id'];
$fecha_deseada = $cita['fecha_deseada'];
$hora_deseada = $cita['hora_deseada'];
$stmt->close();

// Obtener nombre y email del cliente
$stmt_cli = $conn->prepare("SELECT nombre, email FROM usuarios WHERE id = ?");
$stmt_cli->bind_param("i", $cliente_id);
$stmt_cli->execute();
$cli = $stmt_cli->get_result()->fetch_assoc();
$nombre_cliente = $cli['nombre'];
$email_cliente = $cli['email'];
$stmt_cli->close();

$mensaje = '';

// Ejecutar acción
if ($accion == 'aceptar') {
    $precio = floatval($_POST['precio_estimado']);
    $stmt = $conn->prepare("UPDATE citas SET estado = 'pendiente_anticipo', precio_estimado = ? WHERE id = ?");
    $stmt->bind_param("di", $precio, $cita_id);
    $stmt->execute();
    $stmt->close();
    $mensaje = "Cita aceptada, esperando anticipo.";

    // Notificación in-app al cliente
    $notif_msg = "Tu cita #$cita_id ha sido aceptada. Por favor, sube el comprobante de anticipo.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

    // Email al cliente con fecha/hora
    $asunto = "Tu cita en Bohemius ha sido aceptada";
    $cuerpo = "<h2>Hola $nombre_cliente</h2>
               <p>Tu cita del día " . date('d/m/Y', strtotime($fecha_deseada)) . " a las " . substr($hora_deseada, 0, 5) . " ha sido aceptada por el residente.</p>
               <p><strong>Precio estimado total:</strong> $" . number_format($precio, 2) . "</p>
               <p><strong>Anticipo requerido (50%):</strong> $" . number_format($precio * 0.5, 2) . "</p>
               <p>Realiza el anticipo y sube el comprobante desde tu panel de citas.</p>
               <a href='" . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id'>Ver detalles</a>";
    send_email($email_cliente, $asunto, $cuerpo);

} elseif ($accion == 'rechazar') {
    $stmt = $conn->prepare("UPDATE citas SET estado = 'rechazada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $stmt->close();
    $mensaje = "Cita rechazada.";

    // Notificación in-app al cliente
    $notif_msg = "Tu cita #$cita_id ha sido rechazada. Puedes contactar al residente para más detalles.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

    // Email al cliente
    $asunto = "Tu cita en Bohemius ha sido rechazada";
    $cuerpo = "<h2>Hola $nombre_cliente</h2>
               <p>Lamentamos informarte que tu cita del día " . date('d/m/Y', strtotime($fecha_deseada)) . " a las " . substr($hora_deseada, 0, 5) . " ha sido rechazada por el residente.</p>
               <p>Puedes contactar al residente para más detalles o agendar una nueva cita.</p>
               <a href='" . BASE_URL . "/app/cliente/nueva_cita.php'>Agendar nueva cita</a>";
    send_email($email_cliente, $asunto, $cuerpo);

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

    // Notificación in-app al cliente
    $notif_msg = "¡Tu cita #$cita_id ha sido confirmada! Esperamos verte pronto.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

    // Email al cliente
    $asunto = "¡Tu cita en Bohemius está confirmada!";
    $cuerpo = "<h2>Hola $nombre_cliente</h2>
               <p>Tu cita del día " . date('d/m/Y', strtotime($fecha_deseada)) . " a las " . substr($hora_deseada, 0, 5) . " ha sido confirmada.</p>
               <p>¡Te esperamos! Si tienes alguna duda, contacta al residente.</p>";
    send_email($email_cliente, $asunto, $cuerpo);

} elseif ($accion == 'completar') {
    $stmt = $conn->prepare("UPDATE citas SET estado = 'completada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $stmt->close();
    $mensaje = "Cita marcada como completada.";

    // Notificación in-app al cliente
    $notif_msg = "Tu cita #$cita_id ha sido completada. ¡Gracias por confiar en nosotros!";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

    // Email al cliente
    $asunto = "¡Tu cita en Bohemius ha sido completada!";
    $cuerpo = "<h2>Hola $nombre_cliente</h2>
               <p>Tu cita del día " . date('d/m/Y', strtotime($fecha_deseada)) . " a las " . substr($hora_deseada, 0, 5) . " ha sido marcada como completada.</p>
               <p>¡Gracias por elegir Bohemius Tattoo Studio! Esperamos verte pronto para tu próximo trabajo.</p>
               <a href='" . BASE_URL . "/app/cliente/nueva_cita.php'>Agendar nueva cita</a>";
    send_email($email_cliente, $asunto, $cuerpo);
}

header("Location: " . BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id&mensaje=" . urlencode($mensaje));
exit;
?>