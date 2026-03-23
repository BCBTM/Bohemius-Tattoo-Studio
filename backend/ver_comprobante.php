<?php
// /backend/ver_comprobante.php
require_once __DIR__ . '/../config.php';

// Verificar que el usuario esté logueado
session_start();
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit;
}

$file = $_GET['file'] ?? '';
if (empty($file)) {
    http_response_code(400);
    exit;
}

// Permitir solo rutas dentro de la carpeta "comprobantes/"
if (!preg_match('#^comprobantes/[a-zA-Z0-9_\.-]+$#', $file)) {
    http_response_code(403);
    exit;
}

$ruta = UPLOAD_PATH . $file;

if (!file_exists($ruta)) {
    http_response_code(404);
    exit;
}

// Opcional: verificar permisos (cliente dueño de la cita, residente asignado o admin)
// Por ahora lo dejamos accesible a cualquier logueado, pero puedes añadir una consulta a la BD
// para comprobar si el usuario tiene derecho a ver este comprobante.

ob_clean();
header('Content-Type: ' . mime_content_type($ruta));
header('Content-Length: ' . filesize($ruta));
header('Content-Disposition: inline; filename="' . basename($file) . '"');
readfile($ruta);
exit;
?>