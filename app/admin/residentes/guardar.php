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
    // Recoger datos
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'];
    $especialidad = $_POST['especialidad'];
    $descripcion = trim($_POST['descripcion'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');

    // Validar contraseña
    if (strlen($password) < 6) {
        header("Location: agregar.php?error=La contraseña debe tener al menos 6 caracteres");
        exit;
    }

    // Verificar si el email ya existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        header("Location: agregar.php?error=El correo ya está registrado");
        exit;
    }
    $stmt->close();

    // Insertar en usuarios
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO usuarios (rol_id, nombre, email, password, telefono) VALUES (2, ?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $hashed, $telefono);
    if (!$stmt->execute()) {
        header("Location: agregar.php?error=Error al crear usuario: " . $conn->error);
        exit;
    }
    $usuario_id = $stmt->insert_id;
    $stmt->close();

    // Insertar en residentes
    $stmt = $conn->prepare("INSERT INTO residentes (usuario_id, especialidad, descripcion, instagram, facebook, twitter) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $usuario_id, $especialidad, $descripcion, $instagram, $facebook, $twitter);
    if ($stmt->execute()) {
        header("Location: index.php?mensaje=Residente agregado correctamente");
    } else {
        // Si falla, eliminar el usuario insertado (opcional)
        $conn->query("DELETE FROM usuarios WHERE id = $usuario_id");
        header("Location: agregar.php?error=Error al crear residente: " . $conn->error);
    }
    $stmt->close();

} elseif ($accion == 'editar') {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $especialidad = $_POST['especialidad'];
    $descripcion = trim($_POST['descripcion'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');

    // Verificar que el email no esté en uso por otro usuario
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        header("Location: editar.php?id=$id&error=El correo ya está registrado por otro usuario");
        exit;
    }
    $stmt->close();

    // Actualizar usuarios
    if (!empty($password)) {
        if (strlen($password) < 6) {
            header("Location: editar.php?id=$id&error=La contraseña debe tener al menos 6 caracteres");
            exit;
        }
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, password = ?, telefono = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nombre, $email, $hashed, $telefono, $id);
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nombre, $email, $telefono, $id);
    }
    if (!$stmt->execute()) {
        header("Location: editar.php?id=$id&error=Error al actualizar usuario: " . $conn->error);
        exit;
    }
    $stmt->close();

    // Actualizar residentes
    $stmt = $conn->prepare("UPDATE residentes SET especialidad = ?, descripcion = ?, instagram = ?, facebook = ?, twitter = ? WHERE usuario_id = ?");
    $stmt->bind_param("sssssi", $especialidad, $descripcion, $instagram, $facebook, $twitter, $id);
    if ($stmt->execute()) {
        header("Location: index.php?mensaje=Residente actualizado correctamente");
    } else {
        header("Location: editar.php?id=$id&error=Error al actualizar residente: " . $conn->error);
    }
    $stmt->close();

} else {
    header("Location: index.php");
    exit;
}
$conn->close();
exit;