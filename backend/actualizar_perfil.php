<?php
// /backend/actualizar_perfil.php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$usuario_id = $_SESSION['usuario_id'];

$nombre = trim($_POST['nombre']);
$email = trim($_POST['email']);
$telefono = trim($_POST['telefono']);

$password_actual = $_POST['password_actual'] ?? '';
$password_nueva = $_POST['password_nueva'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

$errores = [];

// Validar campos obligatorios
if (empty($nombre) || empty($email)) {
    $errores[] = "Nombre y correo son obligatorios.";
}

// Verificar si el email ya está en uso por otro usuario
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
$stmt->bind_param("si", $email, $usuario_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $errores[] = "El correo electrónico ya está registrado por otro usuario.";
}
$stmt->close();

// Si se intenta cambiar la contraseña, validar
$cambiar_pass = !empty($password_actual) || !empty($password_nueva) || !empty($password_confirm);
if ($cambiar_pass) {
    if (empty($password_actual) || empty($password_nueva) || empty($password_confirm)) {
        $errores[] = "Para cambiar la contraseña, completa todos los campos.";
    } elseif ($password_nueva !== $password_confirm) {
        $errores[] = "La nueva contraseña y su confirmación no coinciden.";
    } elseif (strlen($password_nueva) < 6) {
        $errores[] = "La nueva contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar contraseña actual
        $stmt = $conn->prepare("SELECT password FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $hash = $stmt->get_result()->fetch_assoc()['password'];
        $stmt->close();
        if (!password_verify($password_actual, $hash)) {
            $errores[] = "La contraseña actual es incorrecta.";
        }
    }
}

if (!empty($errores)) {
    // Guardar errores en sesión y redirigir
    $_SESSION['errores_perfil'] = $errores;
    header("Location: " . BASE_URL . "/app/cliente/perfil.php");
    exit;
}

// Actualizar datos básicos
$stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
$stmt->bind_param("sssi", $nombre, $email, $telefono, $usuario_id);
$stmt->execute();
$stmt->close();

// Si se cambió contraseña, actualizarla
if ($cambiar_pass && empty($errores)) {
    $hash_nuevo = password_hash($password_nueva, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hash_nuevo, $usuario_id);
    $stmt->execute();
    $stmt->close();
}

// Actualizar nombre en sesión
$_SESSION['nombre'] = $nombre;

$_SESSION['mensaje_perfil'] = "Perfil actualizado correctamente.";
header("Location: " . BASE_URL . "/app/cliente/perfil.php");
exit;
?>