<?php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mision = trim($_POST['mision'] ?? '');
    $vision = trim($_POST['vision'] ?? '');
    
    // Procesar imagen si se subió
    $imagen_path = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = ROOT_PATH . '/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $filename = 'banner_' . time() . '.' . $extension;
        $destino = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            $imagen_path = 'uploads/' . $filename;
        }
    }
    
    // Actualizar en BD
    if ($imagen_path) {
        $stmt = $conn->prepare("UPDATE info_estudio SET mision = ?, vision = ?, banner_principal = ? WHERE id = 1");
        $stmt->bind_param("sss", $mision, $vision, $imagen_path);
    } else {
        $stmt = $conn->prepare("UPDATE info_estudio SET mision = ?, vision = ? WHERE id = 1");
        $stmt->bind_param("ss", $mision, $vision);
    }
    
    if ($stmt->execute()) {
        header("Location: index.php?actualizado=1");
    } else {
        header("Location: index.php?error=1");
    }
    $stmt->close();
}
?>