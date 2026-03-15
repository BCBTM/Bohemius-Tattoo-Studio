<?php
// /app/admin/guardar_descripcion.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$mision = trim($_POST['mision'] ?? '');
$vision = trim($_POST['vision'] ?? '');

$stmt = $conn->prepare("UPDATE info_estudio SET mision = ?, vision = ? WHERE id = 1");
$stmt->bind_param("ss", $mision, $vision);

if ($stmt->execute()) {
    header("Location: index.php?success=descripcion");
} else {
    header("Location: index.php?error=descripcion");
}
$stmt->close();
$conn->close();
exit;