<?php
// /ver_perfil.php
require_once __DIR__ . '/config.php';

$file = $_GET['file'] ?? '';
if (empty($file)) {
    die("Archivo no especificado");
}

// Validar formato
if (!preg_match('#^perfiles/[a-zA-Z0-9_\.-]+$#', $file)) {
    die("Formato de archivo no válido: " . htmlspecialchars($file));
}

$ruta_completa = UPLOAD_PATH . $file;

// Mostrar información de depuración
echo "Ruta solicitada: " . htmlspecialchars($file) . "<br>";
echo "Ruta completa esperada: " . htmlspecialchars($ruta_completa) . "<br>";

if (!file_exists($ruta_completa)) {
    die("ERROR: El archivo no existe en la ruta esperada.");
}

echo "Archivo encontrado. Sirviendo imagen...<br>";
// Si existe, servimos la imagen
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>