<?php
// /backend/actualizar_admin.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$usuario_id = $_SESSION['usuario_id'];
$nombre = trim($_POST['nombre']);
$email = trim($_POST['email']);
$telefono = trim($_POST['telefono']);
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validaciones básicas
if (empty($nombre) || empty($email)) {
    $error = "Nombre y email son obligatorios.";
    header("Location: " . BASE_URL . "/app/admin/perfil.php?error=" . urlencode($error));
    exit;
}

// Verificar si el email ya está en uso por otro usuario
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
$stmt->bind_param("si", $email, $usuario_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $error = "El correo electrónico ya está registrado por otro usuario.";
    header("Location: " . BASE_URL . "/app/admin/perfil.php?error=" . urlencode($error));
    exit;
}
$stmt->close();

// Preparar la consulta de actualización
if (!empty($new_password)) {
    if ($new_password !== $confirm_password) {
        $error = "Las contraseñas no coinciden.";
        header("Location: " . BASE_URL . "/app/admin/perfil.php?error=" . urlencode($error));
        exit;
    }
    if (strlen($new_password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
        header("Location: " . BASE_URL . "/app/admin/perfil.php?error=" . urlencode($error));
        exit;
    }
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ?, password = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nombre, $email, $telefono, $hashed, $usuario_id);
} else {
    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nombre, $email, $telefono, $usuario_id);
}

if ($stmt->execute()) {
    // Actualizar sesión si cambió el nombre
    $_SESSION['nombre'] = $nombre;
    $mensaje = "Perfil actualizado correctamente.";
    header("Location: " . BASE_URL . "/app/admin/perfil.php?mensaje=" . urlencode($mensaje));
} else {
    $error = "Error al actualizar: " . $conn->error;
    header("Location: " . BASE_URL . "/app/admin/perfil.php?error=" . urlencode($error));
}
$stmt->close();
exit;
?>