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

// Después de tener $cliente_id, consulta su email y nombre
$stmt_cli = $conn->prepare("SELECT email, nombre FROM usuarios WHERE id = ?");
$stmt_cli->bind_param("i", $cliente_id);
$stmt_cli->execute();
$cli = $stmt_cli->get_result()->fetch_assoc();
$email_cliente = $cli['email'];
$nombre_cliente = $cli['nombre'];
$stmt_cli->close();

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
    require_once __DIR__ . '/email_helper.php';
    $asunto = "Tu cita en Bohemius ha sido aceptada";
    $cuerpo = "<h2>Hola {$nombre_cliente}</h2>
            <p>Tu cita del día {$cita['fecha_deseada']} a las {$cita['hora_deseada']} ha sido aceptada por el residente.</p>
            <p><strong>Precio estimado total:</strong> $" . number_format($precio, 2) . "</p>
            <p><strong>Anticipo requerido (50%):</strong> $" . number_format($precio * 0.5, 2) . "</p>
            <p>Realiza el anticipo y sube el comprobante desde tu panel de citas.</p>
            <a href='" . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id'>Ver detalles</a>";
    send_email($email_cliente, $asunto, $cuerpo);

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
    // === EMAIL AL CLIENTE ===
    // Obtener email y nombre del cliente
    $stmt_cli = $conn->prepare("SELECT email, nombre FROM usuarios WHERE id = ?");
    $stmt_cli->bind_param("i", $cliente_id);
    $stmt_cli->execute();
    $cli = $stmt_cli->get_result()->fetch_assoc();
    $email_cliente = $cli['email'];
    $nombre_cliente = $cli['nombre'];
    $stmt_cli->close();

    require_once __DIR__ . '/email_helper.php';
    $asunto = "Tu cita en Bohemius ha sido rechazada";
    $cuerpo = "<h2>Hola $nombre_cliente</h2>
               <p>Lamentamos informarte que tu cita del día {$cita['fecha_deseada']} a las {$cita['hora_deseada']} ha sido rechazada por el residente.</p>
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

    $notif_msg = "¡Tu cita ha sido confirmada! Esperamos verte pronto.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $notif_msg, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();

    $asunto = "¡Tu cita en Bohemius está confirmada!";
    $cuerpo = "<h2>Hola {$nombre_cliente}</h2>
            <p>Tu cita del día {$cita['fecha_deseada']} a las {$cita['hora_deseada']} ha sido confirmada.</p>
            <p>¡Te esperamos! Si tienes alguna duda, contacta al residente.</p>";
    send_email($email_cliente, $asunto, $cuerpo);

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
    // === EMAIL AL CLIENTE ===
    // Obtener email y nombre del cliente
    $stmt_cli = $conn->prepare("SELECT email, nombre FROM usuarios WHERE id = ?");
    $stmt_cli->bind_param("i", $cliente_id);
    $stmt_cli->execute();
    $cli = $stmt_cli->get_result()->fetch_assoc();
    $email_cliente = $cli['email'];
    $nombre_cliente = $cli['nombre'];
    $stmt_cli->close();

    require_once __DIR__ . '/email_helper.php';
    $asunto = "¡Tu cita en Bohemius ha sido completada!";
    $cuerpo = "<h2>Hola $nombre_cliente</h2>
               <p>Tu cita del día {$cita['fecha_deseada']} a las {$cita['hora_deseada']} ha sido marcada como completada.</p>
               <p>¡Gracias por elegir Bohemius Tattoo Studio! Esperamos verte pronto para tu próximo trabajo.</p>
               <a href='" . BASE_URL . "/app/cliente/nueva_cita.php'>Agendar nueva cita</a>";
    send_email($email_cliente, $asunto, $cuerpo);

}

header("Location: " . BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id&mensaje=" . urlencode($mensaje));
exit;
?>