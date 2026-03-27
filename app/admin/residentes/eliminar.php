<?php
// /app/admin/residentes/eliminar.php
require_once __DIR__ . '/../../../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php?error=ID inválido");
    exit;
}

// Eliminar usuario (cascada eliminará el residente)
$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ? AND rol_id = 2");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $mensaje = "Residente eliminado correctamente";
    header("Location: index.php?mensaje=" . urlencode($mensaje));
} else {
    $error = "No se pudo eliminar. Verifica que el residente exista.";
    header("Location: index.php?error=" . urlencode($error));
}
$stmt->close();
$conn->close();
exit;
?>