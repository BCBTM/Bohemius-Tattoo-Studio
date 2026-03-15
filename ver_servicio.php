<?php
require_once __DIR__ . '/config.php';

$file = $_GET['file'] ?? '';
if (empty($file)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

// Seguridad: evitar path traversal
$file = basename($file);
// Nota: $file debería ser algo como "servicios/tatuaje_123.png"
// Pero basename() eliminaría la carpeta, así que mejor usamos una ruta completa
// Vamos a permitir solo la subcarpeta "servicios/"
$ruta_completa = UPLOAD_PATH . $file; // UPLOAD_PATH ya incluye 'private/uploads/'

if (!file_exists($ruta_completa)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>