<?php
// /ver_imagen.php
require_once __DIR__ . '/config.php';

// Obtener el archivo solicitado
$file = $_GET['file'] ?? '';
if (empty($file)) {
    http_response_code(400);
    exit;
}

// Permitir acceso público a banners (sin necesidad de sesión)
$es_banner = (strpos($file, 'banners/') === 0);
if (!$es_banner && !isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit;
}

// Validar que la ruta esté dentro de la carpeta "banners/" (solo por seguridad)
if (!preg_match('#^banners/[a-zA-Z0-9_\.-]+$#', $file)) {
    http_response_code(403);
    exit;
}

$ruta_completa = UPLOAD_PATH . $file;

if (!file_exists($ruta_completa)) {
    http_response_code(404);
    exit;
}

// Limpiar cualquier salida previa
ob_clean();

// Cabeceras para la imagen
header('Content-Type: ' . mime_content_type($ruta_completa));
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>