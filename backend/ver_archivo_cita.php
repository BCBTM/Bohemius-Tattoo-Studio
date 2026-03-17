<?php
// /backend/ver_archivo_cita.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

require_once __DIR__ . '/conexion.php';

$file = $_GET['file'] ?? '';
if (empty($file)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

// Seguridad: evitar path traversal
$file = basename($file); // Elimina posibles rutas relativas

// Extraer ID de cita del nombre del archivo (formato: cita_123_timestamp.ext)
if (!preg_match('/^cita_(\d+)_/', $file, $matches)) {
    die("Nombre de archivo inválido.");
}
$cita_id = (int)$matches[1];

// Verificar permisos según rol
$usuario_id = $_SESSION['usuario_id'];
$rol_id = $_SESSION['rol_id'];

if ($rol_id == 1) {
    // Admin puede todo
    $permiso = true;
} elseif ($rol_id == 2) {
    // Residente: debe ser el residente asignado a la cita
    $stmt = $conn->prepare("SELECT c.id FROM citas c 
                            INNER JOIN residentes r ON c.residente_id = r.id 
                            WHERE c.id = ? AND r.usuario_id = ?");
    $stmt->bind_param("ii", $cita_id, $usuario_id);
    $stmt->execute();
    $stmt->store_result();
    $permiso = ($stmt->num_rows > 0);
    $stmt->close();
} elseif ($rol_id == 3) {
    // Cliente: debe ser el cliente que solicitó la cita
    $stmt = $conn->prepare("SELECT id FROM citas WHERE id = ? AND cliente_id = ?");
    $stmt->bind_param("ii", $cita_id, $usuario_id);
    $stmt->execute();
    $stmt->store_result();
    $permiso = ($stmt->num_rows > 0);
    $stmt->close();
} else {
    $permiso = false;
}

if (!$permiso) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

// Ruta completa del archivo
$ruta_completa = UPLOAD_PATH . 'citas/' . $file;

if (!file_exists($ruta_completa)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Servir el archivo
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>