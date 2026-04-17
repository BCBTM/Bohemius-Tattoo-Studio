<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['usuario_id'])) {
    die("No autorizado: inicia sesión.");
}

$file = $_GET['file'] ?? '';
if (empty($file)) {
    die("No se especificó archivo.");
}

echo "Archivo solicitado: " . htmlspecialchars($file) . "<br>";

if (!preg_match('#^citas/[a-zA-Z0-9_\.-]+$#', $file)) {
    die("Ruta no permitida.");
}

$ruta_completa = UPLOAD_PATH . $file;
echo "Ruta completa esperada: " . $ruta_completa . "<br>";

if (!file_exists($ruta_completa)) {
    die("El archivo no existe en el servidor.");
}

// Mostrar información del archivo
echo "Tamaño del archivo: " . filesize($ruta_completa) . " bytes<br>";
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);
echo "Tipo MIME detectado: " . $mime . "<br>";

// Si todo está bien, servir la imagen
// Limpiar la salida previa (los echos de depuración) y luego enviar cabeceras
// Para que la imagen se muestre, debemos limpiar el buffer y luego enviar cabeceras
ob_clean();
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>