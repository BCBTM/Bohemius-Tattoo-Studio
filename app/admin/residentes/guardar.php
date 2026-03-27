<?php
// /app/admin/residentes/guardar.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$accion = $_POST['accion'] ?? '';

if ($accion == 'agregar') {
    // --- INSERTAR NUEVO RESIDENTE ---
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $telefono = trim($_POST['telefono']);
    $especialidad = $_POST['especialidad'];
    $descripcion = trim($_POST['descripcion']);
    $instagram = trim($_POST['instagram']);
    $facebook = trim($_POST['facebook']);
    $cuenta_pago = trim($_POST['cuenta_pago']);

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($password)) {
        die("Faltan datos obligatorios.");
    }
    if (strlen($password) < 6) {
        die("La contraseña debe tener al menos 6 caracteres.");
    }

    // Verificar si el email ya existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        die("El correo electrónico ya está registrado.");
    }
    $stmt->close();

    // Insertar en usuarios (rol_id = 2 para residente)
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO usuarios (rol_id, nombre, email, password, telefono) VALUES (2, ?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $hashed, $telefono);
    if (!$stmt->execute()) {
        die("Error al insertar usuario: " . $stmt->error);
    }
    $usuario_id = $stmt->insert_id;
    $stmt->close();

    // Insertar en residentes
    $stmt = $conn->prepare("INSERT INTO residentes (usuario_id, especialidad, descripcion, instagram, facebook, cuenta_pago) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $usuario_id, $especialidad, $descripcion, $instagram, $facebook, $cuenta_pago);
    if ($stmt->execute()) {
        header("Location: index.php?mensaje=agregado");
    } else {
        die("Error al insertar residente: " . $stmt->error);
    }
    $stmt->close();

} else {
    // --- EDITAR RESIDENTE EXISTENTE ---
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $especialidad = $_POST['especialidad'];
    $descripcion = trim($_POST['descripcion']);
    $instagram = trim($_POST['instagram']);
    $facebook = trim($_POST['facebook']);
    $cuenta_pago = trim($_POST['cuenta_pago']);

    // Actualizar usuarios
    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nombre, $email, $telefono, $id);
    $stmt->execute();
    $stmt->close();

    // Actualizar residentes
    $stmt = $conn->prepare("UPDATE residentes SET especialidad = ?, descripcion = ?, instagram = ?, facebook = ?, cuenta_pago = ? WHERE usuario_id = ?");
    $stmt->bind_param("sssssii", $especialidad, $descripcion, $instagram, $facebook, $cuenta_pago, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?mensaje=ok");
}
exit;
?>