<?php
// /backend/ver_archivo_cita.php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit;
}

$file = $_GET['file'] ?? '';
if (empty($file)) {
    http_response_code(400);
    exit;
}

if (!preg_match('#^citas/[a-zA-Z0-9_\.-]+$#', $file)) {
    http_response_code(403);
    exit;
}

$ruta_completa = UPLOAD_PATH . $file;

if (!file_exists($ruta_completa)) {
    http_response_code(404);
    exit;
}

ob_clean();
header('Content-Type: ' . mime_content_type($ruta_completa));
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>