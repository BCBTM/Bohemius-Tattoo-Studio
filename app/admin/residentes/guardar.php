<?php
// /app/admin/residentes/guardar.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'agregar') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $telefono = trim($_POST['telefono'] ?? '');
    $especialidad = $_POST['especialidad'];
    $descripcion = trim($_POST['descripcion'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');

    // Validar que no esté vacío
    if (empty($nombre) || empty($email) || empty($password)) {
        die("Faltan campos obligatorios.");
    }

    // Hashear contraseña
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insertar en usuarios
    $stmt = $conn->prepare("INSERT INTO usuarios (rol_id, nombre, email, password, telefono) VALUES (2, ?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $password_hashed, $telefono);
    $stmt->execute();
    $usuario_id = $stmt->insert_id;
    $stmt->close();

    // Insertar en residentes
    $stmt = $conn->prepare("INSERT INTO residentes (usuario_id, especialidad, descripcion, instagram, facebook, twitter, fecha_inicio) VALUES (?, ?, ?, ?, ?, ?, CURDATE())");
    $stmt->bind_param("isssss", $usuario_id, $especialidad, $descripcion, $instagram, $facebook, $twitter);
    $stmt->execute();
    $stmt->close();

    // Redirigir al listado con mensaje de éxito
    header("Location: index.php?success=agregado");
    exit;
} else {
    // Si no es POST o no es la acción correcta, redirigir al listado
    header("Location: index.php");
    exit;
}
?>