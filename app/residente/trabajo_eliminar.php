<?php
// /app/residente/trabajo_eliminar.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$residente_id = $_SESSION['residente_id'] ?? null;
if (!$residente_id) {
    $stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
    $stmt->bind_param("i", $_SESSION['usuario_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $residente_id = $row['id'];
    $_SESSION['residente_id'] = $residente_id;
    $stmt->close();
}

$trabajo_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$trabajo_id) {
    header("Location: trabajos.php");
    exit;
}

// Verificar que el trabajo pertenezca al residente
$check = $conn->prepare("SELECT id FROM trabajos WHERE id = ? AND residente_id = ?");
$check->bind_param("ii", $trabajo_id, $residente_id);
$check->execute();
$check->store_result();
if ($check->num_rows == 0) {
    header("Location: trabajos.php");
    exit;
}
$check->close();

// Obtener las imágenes para borrar los archivos
$imagenes = $conn->query("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = $trabajo_id");
while ($img = $imagenes->fetch_assoc()) {
    $archivo = UPLOAD_PATH . $img['imagen'];
    if (file_exists($archivo)) {
        unlink($archivo); // borrar archivo físico
    }
}

// Eliminar registros de imágenes (ON DELETE CASCADE debería hacerlo, pero por si acaso)
$conn->query("DELETE FROM trabajos_imagenes WHERE trabajo_id = $trabajo_id");

// Eliminar el trabajo
$conn->query("DELETE FROM trabajos WHERE id = $trabajo_id");

header("Location: trabajos.php?mensaje=eliminado");
exit;
?>