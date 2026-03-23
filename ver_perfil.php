<?php
require_once __DIR__ . '/config.php';

$file = $_GET['file'] ?? '';
if (empty($file)) {
    http_response_code(400);
    exit;
}

if (!preg_match('#^perfiles/[a-zA-Z0-9_\.-]+$#', $file)) {
    http_response_code(403);
    exit;
}

$ruta = UPLOAD_PATH . $file;

if (!file_exists($ruta)) {
    http_response_code(404);
    exit;
}

// Limpiar cualquier salida previa
ob_clean();

// Cabeceras correctas
header('Content-Type: ' . mime_content_type($ruta));
header('Content-Length: ' . filesize($ruta));

// Enviar el archivo
readfile($ruta);
exit;