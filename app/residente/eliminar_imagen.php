<?php
// /app/residente/eliminar_imagen.php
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

$imagen_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$trabajo_id = isset($_GET['trabajo']) ? intval($_GET['trabajo']) : 0;
if (!$imagen_id || !$trabajo_id) {
    header("Location: trabajos.php");
    exit;
}

// Verificar que la imagen pertenezca a un trabajo del residente
$stmt = $conn->prepare("SELECT ti.imagen FROM trabajos_imagenes ti
                        INNER JOIN trabajos t ON ti.trabajo_id = t.id
                        WHERE ti.id = ? AND t.id = ? AND t.residente_id = ?");
$stmt->bind_param("iii", $imagen_id, $trabajo_id, $residente_id);
$stmt->execute();
$result = $stmt->get_result();
$img = $result->fetch_assoc();
$stmt->close();

if (!$img) {
    header("Location: trabajo_editar.php?id=$trabajo_id");
    exit;
}

// Borrar archivo físico
$archivo = UPLOAD_PATH . $img['imagen'];
if (file_exists($archivo)) {
    unlink($archivo);
}

// Borrar registro
$conn->query("DELETE FROM trabajos_imagenes WHERE id = $imagen_id");

header("Location: trabajo_editar.php?id=$trabajo_id");
exit;
?>