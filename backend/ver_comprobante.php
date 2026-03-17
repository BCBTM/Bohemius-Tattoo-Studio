<?php
// /backend/ver_comprobante.php
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/backend/conexion.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$file = $_GET['file'] ?? '';
if (empty($file)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

// Seguridad: evitar path traversal
if (strpos($file, '..') !== false || !preg_match('#^comprobantes/[a-zA-Z0-9_\.-]+$#', $file)) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$ruta_completa = UPLOAD_PATH . $file;

if (!file_exists($ruta_completa)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Verificar permisos: solo el residente asignado o el cliente propietario de la cita
// Extraer cita_id del nombre del archivo
if (!preg_match('/^comprobante_(\d+)_/', basename($file), $matches)) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}
$cita_id = $matches[1];

$usuario_id = $_SESSION['usuario_id'];
$rol_id = $_SESSION['rol_id'];

if ($rol_id == 1) {
    // Admin puede todo
} elseif ($rol_id == 2) {
    // Residente: debe ser el residente asignado a la cita
    $stmt = $conn->prepare("SELECT id FROM citas WHERE id = ? AND residente_id = (SELECT id FROM residentes WHERE usuario_id = ?)");
    $stmt->bind_param("ii", $cita_id, $usuario_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows == 0) {
        header('HTTP/1.0 403 Forbidden');
        exit;
    }
    $stmt->close();
} elseif ($rol_id == 3) {
    // Cliente: debe ser el cliente que solicitó la cita
    $stmt = $conn->prepare("SELECT id FROM citas WHERE id = ? AND cliente_id = ?");
    $stmt->bind_param("ii", $cita_id, $usuario_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows == 0) {
        header('HTTP/1.0 403 Forbidden');
        exit;
    }
    $stmt->close();
} else {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
header('Content-Disposition: inline; filename="' . basename($file) . '"');
readfile($ruta_completa);
exit;
?>