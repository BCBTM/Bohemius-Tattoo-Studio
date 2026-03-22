<?php
require_once __DIR__ . '/config.php';
session_start();

// Al inicio, después de session_start()
$file = $_GET['file'] ?? '';
// Si es un banner, permitir acceso público
if (strpos($file, 'banners/') === 0) {
    // no verificar sesión
} elseif (!isset($_SESSION['usuario_id'])) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

// Obtener el nombre del archivo
$file = $_GET['file'] ?? '';
if (empty($file)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

// Seguridad básica
$file = basename($file);

// Si el archivo es el banner, permitir acceso público
if (strpos($file, 'banner_') === 0) {
    // Es el banner, acceso público
    $ruta_completa = UPLOAD_PATH . 'banners/' . $file;
} else {
    // Para otras imágenes, requerir sesión
    if (!isset($_SESSION['usuario_id'])) {
        header('HTTP/1.0 403 Forbidden');
        exit;
    }
    $ruta_completa = UPLOAD_PATH . 'banners/' . $file; // Ajusta según tus carpetas
}

// Verificar que el archivo existe
if (!file_exists($ruta_completa)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Servir la imagen
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;

// Generar nombre único
$extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
$nombre_unico = 'tatuaje_' . time() . '.' . $extension;
$ruta_destino = UPLOAD_PATH . 'servicios/' . $nombre_unico; // Ruta física

// Mover archivo
if (move_uploaded_file($tmp_name, $ruta_destino)) {
    // Guardar solo el nombre en la BD (sin carpeta)
    $stmt = $conn->prepare("UPDATE servicios SET imagen = ? WHERE id = ?");
    $stmt->bind_param("si", $nombre_unico, $servicio_id);
    // ...
}

?>