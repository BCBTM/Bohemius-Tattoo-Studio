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

// Verificar que la cita pertenezca al residente
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$residente = $stmt->get_result()->fetch_assoc();
$residente_id = $residente['id'];
$stmt->close();

// Obtener la cita para asegurar que es de este residente
$stmt = $conn->prepare("SELECT id FROM citas WHERE id = ? AND residente_id = ?");
$stmt->bind_param("ii", $cita_id, $residente_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
if (!$cita) {
    die("No tienes permiso para modificar esta cita.");
}
$stmt->close();

// Ejecutar acción
if ($accion == 'aceptar') {
    $precio = floatval($_POST['precio_estimado']);
    $stmt = $conn->prepare("UPDATE citas SET estado = 'pendiente_anticipo', precio_estimado = ? WHERE id = ?");
    $stmt->bind_param("di", $precio, $cita_id);
    $stmt->execute();
    // Después de actualizar el estado a 'pendiente_anticipo'
    $mensaje = "Tu cita #$cita_id ha sido aceptada. Por favor, sube el comprobante de anticipo.";
    $enlace = BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id";
    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
    $stmt_notif->bind_param("iss", $cliente_id, $mensaje, $enlace);
    $stmt_notif->execute();
    $stmt_notif->close();
} elseif ($accion == 'rechazar') {
    $stmt = $conn->prepare("UPDATE citas SET estado = 'rechazada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $mensaje = "Cita rechazada.";
} elseif ($accion == 'confirmar') {
    $stmt = $conn->prepare("UPDATE citas SET estado = 'confirmada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $mensaje = "Cita confirmada.";
} elseif ($accion == 'completar') {
    $stmt = $conn->prepare("UPDATE citas SET estado = 'completada' WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $mensaje = "Cita marcada como completada.";
}

header("Location: " . BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id&mensaje=" . urlencode($mensaje));
exit;
?>