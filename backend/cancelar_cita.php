<?php
// /backend/cancelar_cita.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$cita_id = intval($_POST['cita_id']);
$cliente_id = $_SESSION['usuario_id'];

// Verificar que la cita pertenezca al cliente y esté en estado pendiente_anticipo
$stmt = $conn->prepare("SELECT id, estado FROM citas WHERE id = ? AND cliente_id = ?");
$stmt->bind_param("ii", $cita_id, $cliente_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cita || $cita['estado'] != 'pendiente_anticipo') {
    die("No puedes cancelar esta cita.");
}

// Actualizar estado
$stmt = $conn->prepare("UPDATE citas SET estado = 'cancelada_cliente' WHERE id = ?");
$stmt->bind_param("i", $cita_id);
if ($stmt->execute()) {
    // Opcional: notificar al residente
    // Obtener residente_id de la cita
    $stmt_res = $conn->prepare("SELECT residente_id FROM citas WHERE id = ?");
    $stmt_res->bind_param("i", $cita_id);
    $stmt_res->execute();
    $res_id = $stmt_res->get_result()->fetch_assoc()['residente_id'];
    $stmt_res->close();
    if ($res_id) {
        $stmt_user = $conn->prepare("SELECT usuario_id FROM residentes WHERE id = ?");
        $stmt_user->bind_param("i", $res_id);
        $stmt_user->execute();
        $usuario_res = $stmt_user->get_result()->fetch_assoc()['usuario_id'];
        $stmt_user->close();
        if ($usuario_res) {
            $mensaje = "El cliente ha cancelado la cita #$cita_id.";
            $enlace = BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id";
            $stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
            $stmt_notif->bind_param("iss", $usuario_res, $mensaje, $enlace);
            $stmt_notif->execute();
            $stmt_notif->close();
        }
    }
    header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?mensaje=cancelada");
    exit;
} else {
    die("Error al cancelar: " . $conn->error);
}
?>