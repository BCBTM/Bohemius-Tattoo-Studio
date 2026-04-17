<?php
require_once __DIR__ . '/config.php';

// Permitir acceso público a banners
if (strpos($file, 'banners/') === 0) {
    // acceso libre
} elseif (!isset($_SESSION['usuario_id'])) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$file = $_GET['file'] ?? '';
if (empty($file)) {
    http_response_code(400);
    exit;
}

// Permitir solo rutas dentro de la carpeta "banners/"
if (!preg_match('#^banners/[a-zA-Z0-9_\.-]+$#', $file)) {
    http_response_code(403);
    exit;
}

$ruta = UPLOAD_PATH . $file;

if (!file_exists($ruta)) {
    http_response_code(404);
    exit;
}

ob_clean();
header('Content-Type: ' . mime_content_type($ruta));
header('Content-Length: ' . filesize($ruta));
readfile($ruta);
exit;