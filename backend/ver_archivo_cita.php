<?php
// /backend/ver_archivo_cita.php
require_once __DIR__ . '/../config.php';
session_start();

// Solo usuarios logueados (cliente, residente, admin) pueden ver archivos de citas
if (!isset($_SESSION['usuario_id'])) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

$archivo = $_GET['file'] ?? '';
if (empty($archivo)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

// Seguridad: evitar path traversal
$archivo = basename($archivo); // solo el nombre, sin rutas

// Construir ruta completa
$ruta_completa = UPLOAD_PATH . 'citas/' . $archivo;

// Verificar que el archivo exista
if (!file_exists($ruta_completa)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Opcional: verificar que el usuario tenga permiso para ver este archivo
// Por ejemplo, si es cliente, que la cita le pertenezca; si es residente, que la cita esté asignada a él.
$cita_id = $_GET['cita_id'] ?? 0;
if ($cita_id) {
    require_once __DIR__ . '/conexion.php';
    $stmt = $conn->prepare("SELECT cliente_id, residente_id FROM citas WHERE id = ?");
    $stmt->bind_param("i", $cita_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cita = $result->fetch_assoc();
    $stmt->close();
    
    $rol = $_SESSION['rol_id'];
    $user_id = $_SESSION['usuario_id'];
    
    // Si es cliente, debe ser el dueño de la cita
    if ($rol == 3 && $cita['cliente_id'] != $user_id) {
        header('HTTP/1.0 403 Forbidden');
        exit;
    }
    // Si es residente, debe ser el residente asignado
    if ($rol == 2) {
        // Obtener residente_id a partir del usuario_id
        $stmt2 = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
        $stmt2->bind_param("i", $user_id);
        $stmt2->execute();
        $res = $stmt2->get_result()->fetch_assoc();
        $residente_id = $res['id'] ?? null;
        $stmt2->close();
        if ($cita['residente_id'] != $residente_id) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
    }
    // Admin puede ver todo (rol 1)
}

// Servir el archivo
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $ruta_completa);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta_completa));
readfile($ruta_completa);
exit;
?>