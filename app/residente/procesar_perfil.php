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

$nombre = trim($_POST['nombre']);
$email = trim($_POST['email']);
$telefono = trim($_POST['telefono']);
$especialidad = $_POST['especialidad'];
$descripcion = trim($_POST['descripcion']);
$instagram = trim($_POST['instagram']);
$facebook = trim($_POST['facebook']);
$twitter = trim($_POST['twitter']);
$cuenta_pago = trim($_POST['cuenta_pago']);

// Actualizar tabla usuarios
$stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
$stmt->bind_param("sssi", $nombre, $email, $telefono, $usuario_id);
$stmt->execute();
$stmt->close();

// Manejo de foto de perfil
$foto_perfil = null;
if (!empty($_FILES['foto']['name'])) {
    $archivo = $_FILES['foto'];
    $tipo = $archivo['type'];
    $tmp_name = $archivo['tmp_name'];
    $error = $archivo['error'];
    $size = $archivo['size'];

    $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024;

    if ($error === UPLOAD_ERR_OK && in_array($tipo, $permitidos) && $size <= $max_size) {
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombre_unico = 'residente_' . $usuario_id . '_' . time() . '.' . $extension;
        $ruta_destino = UPLOAD_PATH . 'perfiles/' . $nombre_unico;
        $ruta_bd = 'perfiles/' . $nombre_unico;

        if (move_uploaded_file($tmp_name, $ruta_destino)) {
            $foto_perfil = $ruta_bd;
        }
    }
}

// Actualizar residentes (incluyendo cuenta_pago)
$sql = "UPDATE residentes SET especialidad = ?, descripcion = ?, instagram = ?, facebook = ?, twitter = ?";
$params = [$especialidad, $descripcion, $instagram, $facebook, $twitter];
$types = "sssss";

if ($foto_perfil !== null) {
    $sql .= ", foto_perfil = ?";
    $params[] = $foto_perfil;
    $types .= "s";
}
$sql .= ", cuenta_pago = ?";
$params[] = $cuenta_pago;
$types .= "s";

$sql .= " WHERE usuario_id = ?";
$params[] = $usuario_id;
$types .= "i";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$stmt->close();

// Actualizar nombre en sesión
$_SESSION['nombre'] = $nombre;

header("Location: perfil.php?mensaje=ok");
exit;
?>