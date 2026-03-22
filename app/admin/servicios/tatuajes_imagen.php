<?php
// /app/admin/servicios/tatuajes_imagen.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$servicio_id = 1; // ID del servicio "Tatuaje personalizado"
$mensaje = '';
$error = '';

// Obtener la imagen actual de la base de datos
$stmt = $conn->prepare("SELECT imagen FROM servicios WHERE id = ?");
$stmt->bind_param("i", $servicio_id);
$stmt->execute();
$result = $stmt->get_result();
$servicio = $result->fetch_assoc();
$imagen_actual = $servicio['imagen'] ?? null;
$stmt->close();

// Procesar subida de nueva imagen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {
    $archivo = $_FILES['imagen'];
    $nombre_original = $archivo['name'];
    $tipo = $archivo['type'];
    $tmp_name = $archivo['tmp_name'];
    $error_upload = $archivo['error'];
    $size = $archivo['size'];

    // Validaciones
    $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if ($error_upload !== UPLOAD_ERR_OK) {
        $error = "Error al subir el archivo. Código: $error_upload";
    } elseif (!in_array($tipo, $permitidos)) {
        $error = "Tipo de archivo no permitido. Solo JPG, PNG, GIF o WEBP.";
    } elseif ($size > $max_size) {
        $error = "El archivo excede el tamaño máximo de 5MB.";
    } else {
        // Generar nombre único
        $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
        $nombre_unico = 'tatuaje_' . time() . '.' . $extension;
        $ruta_destino = UPLOAD_PATH . 'servicios/' . $nombre_unico;
        $ruta_bd = 'servicios/' . $nombre_unico;

        // Mover archivo
        if (move_uploaded_file($tmp_name, $ruta_destino)) {
            // Actualizar base de datos
            $stmt = $conn->prepare("UPDATE servicios SET imagen = ? WHERE id = ?");
            $stmt->bind_param("si", $ruta_bd, $servicio_id);
            if ($stmt->execute()) {
                $mensaje = "Imagen actualizada correctamente.";
                $imagen_actual = $ruta_bd; // Actualizar variable para mostrar la nueva imagen
            } else {
                $error = "Error al actualizar la base de datos: " . $conn->error;
            }
            $stmt->close();
        } else {
            $error = "Error al mover el archivo subido.";
        }
    }
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Imagen de Tatuajes</h1>
        <a href="<?= BASE_URL ?>/app/admin/servicios/tatuajes.php" class="btn-volver">← Volver</a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="form-section">
        <h2>Imagen representativa para la sección de tatuajes</h2>

        <?php if ($imagen_actual): ?>
            <div class="current-image">
                <p><strong>Imagen actual:</strong></p>
                <img src="<?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($imagen_actual) ?>" alt="Imagen de tatuajes" style="max-width: 300px; max-height: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
            </div>
        <?php else: ?>
            <p>No hay imagen actualmente.</p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form-upload">
            <div class="form-group">
                <label for="imagen">Seleccionar nueva imagen:</label>
                <input type="file" name="imagen" id="imagen" accept="image/*" required>
            </div>
            <button type="submit" class="btn">Subir imagen</button>
        </form>
    </section>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>