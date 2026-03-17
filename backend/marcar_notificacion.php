<?php
session_start();
if (!isset($_SESSION['usuario_id'])) exit;
require_once __DIR__ . '/conexion.php';
$id = intval($_POST['id'] ?? 0);
if ($id) {
    $stmt = $conn->prepare("UPDATE notificaciones SET leido = 1 WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION['usuario_id']);
    $stmt->execute();
}
?>