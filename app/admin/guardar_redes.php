<?php
// /app/admin/guardar-redes.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

// Incluir conexión (si no está en config.php)
require_once ROOT_PATH . '/backend/conexion.php';

// Recoger datos del formulario
$instagram = trim($_POST['instagram'] ?? '');
$facebook  = trim($_POST['facebook'] ?? '');
$whatsapp   = trim($_POST['whatsapp'] ?? ''); // Si tienes campo whatsapp

// Actualizar en la base de datos (asumiendo que la tabla info_estudio tiene id=1)
$stmt = $conn->prepare("UPDATE info_estudio SET instagram = ?, facebook = ?, whatsapp = ? WHERE id = 1");
$stmt->bind_param("sss", $instagram, $facebook, $whatsapp);

if ($stmt->execute()) {
    // Redirigir de vuelta al panel con mensaje de éxito
    header("Location: index.php?success=redes");
} else {
    // Error
    header("Location: index.php?error=redes");
}
$stmt->close();
$conn->close();
exit;