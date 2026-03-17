<?php
// /app/residente/procesar_perfil.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea residente
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$residente_id = $_SESSION['usuario_id']; // O el id del residente en la tabla residentes

// Recoger datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$especialidad = $_POST['especialidad'] ?? '';
$descripcion = trim($_POST['descripcion'] ?? '');
$instagram = trim($_POST['instagram'] ?? '');
$facebook = trim($_POST['facebook'] ?? '');
$twitter = trim($_POST['twitter'] ?? '');

// Actualizar tabla usuarios
$stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
$stmt->bind_param("sssi", $nombre, $email, $telefono, $residente_id);
$stmt->execute();
$stmt->close();

// Actualizar tabla residentes
$stmt = $conn->prepare("UPDATE residentes SET especialidad = ?, descripcion = ?, instagram = ?, facebook = ?, twitter = ? WHERE usuario_id = ?");
$stmt->bind_param("sssssi", $especialidad, $descripcion, $instagram, $facebook, $twitter, $residente_id);
$stmt->execute();
$stmt->close();

// ---- PROCESAR SUBIDA DE FOTO DE PERFIL ----
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $archivo = $_FILES['foto'];
    $nombre_original = $archivo['name'];
    $tipo = $archivo['type'];
    $tmp_name = $archivo['tmp_name'];
    $error = $archivo['error'];
    $size = $archivo['size'];

    // Validaciones
    $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($tipo, $permitidos)) {
        die("Tipo de archivo no permitido. Solo JPG, PNG, GIF o WEBP.");
    }
    if ($size > $max_size) {
        die("El archivo excede el tamaño máximo de 5MB.");
    }

    // Generar nombre único
    $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $nombre_unico = 'residente_' . $residente_id . '_' . time() . '.' . $extension;
    $ruta_destino = UPLOAD_PATH . 'perfiles/' . $nombre_unico;
    $ruta_bd = 'perfiles/' . $nombre_unico;

    // Mover archivo
    if (move_uploaded_file($tmp_name, $ruta_destino)) {
        // Actualizar la BD con la nueva ruta
        $stmt = $conn->prepare("UPDATE residentes SET foto_perfil = ? WHERE usuario_id = ?");
        $stmt->bind_param("si", $ruta_bd, $residente_id);
        $stmt->execute();
        $stmt->close();
    } else {
        die("Error al mover el archivo subido.");
    }
}

// Redirigir de vuelta al perfil con mensaje de éxito
header("Location: perfil.php?success=1");
exit;
?>