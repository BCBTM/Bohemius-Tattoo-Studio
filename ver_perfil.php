<?php
// /ver_perfil.php
require_once __DIR__ . '/config.php';

$file = $_GET['file'] ?? '';
if (empty($file)) {
    die("Archivo no especificado");
}

// Validar que la ruta sea segura
if (!preg_match('#^perfiles/[a-zA-Z0-9_\.-]+$#', $file)) {
    die("Ruta no permitida");
}

$ruta_completa = UPLOAD_PATH . $file;

if (!file_exists($ruta_completa)) {
    die("Archivo no encontrado: " . $ruta_completa);
}

// Determinar tipo MIME
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

// Enviar cabeceras
header("Content-Type: $mime");
header("Content-Length: " . filesize($ruta_completa));
header("Content-Disposition: inline; filename=\"" . basename($file) . "\"");

// Leer y enviar el archivo
readfile($ruta_completa);
exit;
?>