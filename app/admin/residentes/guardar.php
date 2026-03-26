<?php
// /app/admin/residentes/guardar.php
require_once __DIR__ . '/../../../config.php';


if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$id = intval($_POST['id']);
$nombre = trim($_POST['nombre']);
$email = trim($_POST['email']);
$telefono = trim($_POST['telefono']);
$especialidad = $_POST['especialidad'];
$descripcion = trim($_POST['descripcion']);
$instagram = trim($_POST['instagram']);
$facebook = trim($_POST['facebook']);
$twitter = trim($_POST['twitter']);
$cuenta_pago = trim($_POST['cuenta_pago']);

// Actualizar usuarios
$stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
$stmt->bind_param("sssi", $nombre, $email, $telefono, $id);
$stmt->execute();
$stmt->close();

// Actualizar residentes (incluyendo cuenta_pago)
$stmt = $conn->prepare("UPDATE residentes SET especialidad = ?, descripcion = ?, instagram = ?, facebook = ?, twitter = ?, cuenta_pago = ? WHERE usuario_id = ?");
$stmt->bind_param("ssssssi", $especialidad, $descripcion, $instagram, $facebook, $twitter, $cuenta_pago, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?mensaje=ok");
exit;
?>