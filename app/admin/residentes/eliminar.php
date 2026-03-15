<?php
// /app/admin/residentes/eliminar.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Eliminar residente (la tabla residentes tiene ON DELETE CASCADE desde usuario_id)
$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ? AND rol_id = 2");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: index.php?mensaje=Residente eliminado correctamente");
} else {
    header("Location: index.php?error=No se pudo eliminar: " . $conn->error);
}
$stmt->close();
$conn->close();
exit;