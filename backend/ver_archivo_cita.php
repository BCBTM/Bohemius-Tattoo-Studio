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

// Validar que esté dentro de citas/
if (!preg_match('#^citas/[a-zA-Z0-9_\.-]+$#', $file)) {
    die("Ruta no permitida.");
}

$ruta_completa = UPLOAD_PATH . $file;
echo "Ruta completa esperada: " . $ruta_completa . "<br>";

if (!file_exists($ruta_completa)) {
    die("El archivo no existe en el servidor.");
}

// Si llega hasta aquí, mostrar la imagen
header('Content-Type: ' . mime_content_type($ruta_completa));
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>