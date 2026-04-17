<?php
// /app/admin/subir_foto.php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Procesar subida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['banner'])) {
    $archivo = $_FILES['banner'];
    $error = $archivo['error'];

    if ($error !== UPLOAD_ERR_OK) {
        die("Error al subir el archivo. Código: $error");
    }

    // Validar tipo
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $tipo_real = finfo_file($finfo, $archivo['tmp_name']);
    finfo_close($finfo);

    if (!in_array($tipo_real, $tipos_permitidos)) {
        die("Tipo de archivo no permitido.");
    }

    // Validar tamaño (máx 5MB)
    if ($archivo['size'] > 5 * 1024 * 1024) {
        die("El archivo excede 5MB.");
    }

    // Generar nombre único
    $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $nombre_unico = 'banner_' . time() . '.' . $extension;
    $ruta_destino = UPLOAD_PATH . 'banners/' . $nombre_unico;

    // Crear carpeta si no existe
    if (!is_dir(UPLOAD_PATH . 'banners/')) {
        mkdir(UPLOAD_PATH . 'banners/', 0777, true);
    }

    if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
        // Guardar solo el nombre en la BD
        $stmt = $conn->prepare("UPDATE info_estudio SET banner_principal = ? WHERE id = 1");
        $ruta_bd = 'banners/' . $nombre_unico;
        $stmt->bind_param("s", $ruta_bd);
        if ($stmt->execute()) {
            header("Location: index.php?success=banner");
            exit;
        } else {
            die("Error al actualizar la BD: " . $stmt->error);
        }
        $stmt->close();
    } else {
        die("Error al mover el archivo.");
    }
}

// Mostrar formulario
$banner_actual = null;
$stmt = $conn->prepare("SELECT banner_principal FROM info_estudio WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$banner_actual = $result->fetch_assoc()['banner_principal'] ?? null;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir banner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
</head>
<body>
    <?php include ROOT_PATH . '/includes/header.php'; ?>
    <div class="admin-container">
        <h1>Actualizar imagen principal</h1>
        <?php if ($banner_actual): ?>
            <div class="current-image">
                <p>Imagen actual:</p>
                <img src="<?= UPLOAD_URL . urlencode($banner_actual) ?>" style="max-width:300px;">
            </div>
        <?php endif; ?>
        <form action="subir_foto.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Selecciona nueva imagen:</label>
                <input type="file" name="banner" accept="image/*" required>
            </div>
            <button type="submit" class="btn">Subir imagen</button>
        </form>
        <p><a href="javascript:history.back()" class="btn-volver">← Volver</a></p>
    </div>
    <?php include ROOT_PATH . '/includes/footer.php'; ?>
</body>
</html>