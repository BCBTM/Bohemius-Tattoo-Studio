<?php
// /ver_trabajo.php
require_once __DIR__ . '/config.php';

$file = $_GET['file'] ?? '';
if (empty($file)) {
    http_response_code(400);
    exit;
}

// Solo permitir rutas dentro de la carpeta "trabajos/"
if (!preg_match('#^trabajos/[a-zA-Z0-9_\.-]+$#', $file)) {
    http_response_code(403);
    exit;
}

$ruta = UPLOAD_PATH . $file;

if (!file_exists($ruta)) {
    http_response_code(404);
    exit;
}

// Limpiar salida previa
ob_clean();
header('Content-Type: ' . mime_content_type($ruta));
header('Content-Length: ' . filesize($ruta));
readfile($ruta);
exit;
?>