<?php
// /app/admin/subir_foto.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['banner'])) {
    $target_dir = ROOT_PATH . '/uploads/banners/';
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($_FILES['banner']['name']);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Validar que sea imagen
    $check = getimagesize($_FILES['banner']['tmp_name']);
    if ($check === false) {
        $error = "El archivo no es una imagen.";
    } elseif ($_FILES['banner']['size'] > 5000000) {
        $error = "El archivo es demasiado grande (máx 5MB).";
    } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        $error = "Solo se permiten JPG, JPEG, PNG y GIF.";
    } elseif (move_uploaded_file($_FILES['banner']['tmp_name'], $target_file)) {
        // Guardar ruta relativa en BD
        $ruta_relativa = 'uploads/banners/' . $file_name;
        $stmt = $conn->prepare("UPDATE info_estudio SET banner_principal = ? WHERE id = 1");
        $stmt->bind_param("s", $ruta_relativa);
        if ($stmt->execute()) {
            $success = "Banner actualizado correctamente.";
        } else {
            $error = "Error al guardar en la base de datos.";
        }
        $stmt->close();
    } else {
        $error = "Hubo un error al subir el archivo.";
    }
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <h1>Actualizar Banner Principal</h1>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="banner">Selecciona una nueva imagen:</label>
            <input type="file" name="banner" id="banner" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary">Subir</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>