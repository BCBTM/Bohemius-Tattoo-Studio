<?php
// /app/residente/procesar_perfil.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$usuario_id = $_SESSION['usuario_id'];

// Recoger datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$especialidad = $_POST['especialidad'] ?? '';
$descripcion = trim($_POST['descripcion'] ?? '');
$instagram = trim($_POST['instagram'] ?? '');
$facebook = trim($_POST['facebook'] ?? '');
$twitter = trim($_POST['twitter'] ?? '');

// Validaciones básicas
if (empty($nombre) || empty($email) || empty($especialidad)) {
    die("Faltan campos obligatorios.");
}

// Actualizar tabla usuarios
$stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
$stmt->bind_param("sssi", $nombre, $email, $telefono, $usuario_id);
if (!$stmt->execute()) {
    die("Error al actualizar usuario: " . $conn->error);
}
$stmt->close();

// Procesar foto de perfil si se subió una nueva
$foto_ruta = null;
if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == UPLOAD_ERR_OK) {
    $archivo = $_FILES['foto_perfil'];
    $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $nombre_unico = 'residente_' . $usuario_id . '_' . time() . '.' . $extension;
    $ruta_destino = ROOT_PATH . '/uploads/perfiles/' . $nombre_unico;
    
    // Crear carpeta si no existe
    if (!is_dir(ROOT_PATH . '/uploads/perfiles')) {
        mkdir(ROOT_PATH . '/uploads/perfiles', 0777, true);
    }
    
    if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
        $foto_ruta = 'uploads/perfiles/' . $nombre_unico;
    } else {
        die("Error al subir la foto.");
    }
}

// Actualizar tabla residentes
if ($foto_ruta) {
    $stmt = $conn->prepare("UPDATE residentes SET especialidad = ?, descripcion = ?, instagram = ?, facebook = ?, twitter = ?, foto_perfil = ? WHERE usuario_id = ?");
    $stmt->bind_param("ssssssi", $especialidad, $descripcion, $instagram, $facebook, $twitter, $foto_ruta, $usuario_id);
} else {
    $stmt = $conn->prepare("UPDATE residentes SET especialidad = ?, descripcion = ?, instagram = ?, facebook = ?, twitter = ? WHERE usuario_id = ?");
    $stmt->bind_param("sssssi", $especialidad, $descripcion, $instagram, $facebook, $twitter, $usuario_id);
}

if ($stmt->execute()) {
    header("Location: index.php?mensaje=Perfil actualizado correctamente");
} else {
    die("Error al actualizar residente: " . $conn->error);
}
$stmt->close();
$conn->close();
exit;
?>