<?php
// /backend/procesar_cuidados.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tatuajes
    $tatuaje_titulo = trim($_POST['tatuaje_titulo']);
    $tatuaje_contenido = trim($_POST['tatuaje_contenido']);
    
    $stmt = $conn->prepare("UPDATE contenido_cuidados SET titulo = ?, contenido = ? WHERE tipo = 'Tatuaje'");
    $stmt->bind_param("ss", $tatuaje_titulo, $tatuaje_contenido);
    $stmt->execute();
    $stmt->close();

    // Perforaciones
    $perforacion_titulo = trim($_POST['perforacion_titulo']);
    $perforacion_contenido = trim($_POST['perforacion_contenido']);
    
    $stmt = $conn->prepare("UPDATE contenido_cuidados SET titulo = ?, contenido = ? WHERE tipo = 'Perforación'");
    $stmt->bind_param("ss", $perforacion_titulo, $perforacion_contenido);
    $stmt->execute();
    $stmt->close();

    header("Location: " . BASE_URL . "/app/admin/cuidados.php?mensaje=" . urlencode("Contenidos actualizados correctamente"));
    exit;
} else {
    header("Location: " . BASE_URL . "/app/admin/cuidados.php");
    exit;
}
?>