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
    header("Location: index.php?error=ID inválido");
    exit;
}

// Intentar eliminar (cascada)
$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ? AND rol_id = 2");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $mensaje = "Residente eliminado correctamente";
        header("Location: index.php?mensaje=" . urlencode($mensaje));
        exit;
    } else {
        // No se eliminó ninguna fila (quizás no era residente)
        $error = "No se encontró un residente con ese ID.";
        header("Location: index.php?error=" . urlencode($error));
        exit;
    }
} else {
    // Error de MySQL (por ejemplo, clave foránea)
    $error = "Error al eliminar: " . $stmt->error;
    // Para depuración, puedes mostrarlo en pantalla (quítalo en producción)
    die($error);
    // O redirigir con mensaje:
    // header("Location: index.php?error=" . urlencode($error));
}
$stmt->close();
$conn->close();
exit;
?>