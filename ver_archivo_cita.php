<?php
// /ver_archivo_cita.php
require_once __DIR__ . '/config.php';
session_start();

// Solo usuarios logueados pueden ver archivos (residentes y admin, quizás también el propio cliente)
if (!isset($_SESSION['usuario_id'])) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$file = $_GET['file'] ?? '';
if (empty($file)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

// Seguridad: solo permitir archivos dentro de la carpeta citas/
if (strpos($file, '..') !== false || !preg_match('#^citas/[a-zA-Z0-9_\.-]+$#', $file)) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$ruta_completa = UPLOAD_PATH . $file; // UPLOAD_PATH apunta a .../private/uploads/

if (!file_exists($ruta_completa)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Determinar el tipo MIME
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>