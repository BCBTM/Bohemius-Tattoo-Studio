<?php
// /app/admin/servicios/perforaciones_imagen.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$servicio_id = 2; // ID del servicio "Perforación"

// Obtener imagen actual
$stmt = $conn->prepare("SELECT imagen FROM servicios WHERE id = ?");
$stmt->bind_param("i", $servicio_id);
$stmt->execute();
$result = $stmt->get_result();
$servicio = $result->fetch_assoc();
$stmt->close();
$imagen_actual = $servicio['imagen'] ?? null;

// Procesar subida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {
    $archivo = $_FILES['imagen'];
    $nombre_original = $archivo['name'];
    $tipo = $archivo['type'];
    $tmp_name = $archivo['tmp_name'];
    $error = $archivo['error'];
    $size = $archivo['size'];

    $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if ($error !== UPLOAD_ERR_OK) {
        $mensaje = "Error al subir el archivo. Código: $error";
    } elseif (!in_array($tipo, $permitidos)) {
        $mensaje = "Tipo de archivo no permitido. Solo JPG, PNG, GIF o WEBP.";
    } elseif ($size > $max_size) {
        $mensaje = "El archivo excede el tamaño máximo de 5MB.";
    } else {
        $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
        $nombre_unico = 'perforacion_' . time() . '.' . $extension;
        $ruta_destino = UPLOAD_PATH . 'servicios/' . $nombre_unico;
        $ruta_bd = 'servicios/' . $nombre_unico;

        // Crear carpeta si no existe
        if (!is_dir(UPLOAD_PATH . 'servicios/')) {
            mkdir(UPLOAD_PATH . 'servicios/', 0777, true);
        }

        if (move_uploaded_file($tmp_name, $ruta_destino)) {
            $stmt = $conn->prepare("UPDATE servicios SET imagen = ? WHERE id = ?");
            $stmt->bind_param("si", $ruta_bd, $servicio_id);
            if ($stmt->execute()) {
                $mensaje = "Imagen actualizada correctamente.";
                $imagen_actual = $ruta_bd;
            } else {
                $mensaje = "Error al actualizar la base de datos: " . $conn->error;
            }
            $stmt->close();
        } else {
            $mensaje = "Error al mover el archivo subido.";
        }
    }
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Imagen de Perforaciones</h1>
        <a href="<?= BASE_URL ?>/app/admin/servicios/perforaciones.php" class="btn-volver">← Volver</a>
    </div>

    <?php if (isset($mensaje)): ?>
        <div class="alert <?= strpos($mensaje, 'Exito Total') !== false ? 'alert-success' : 'alert-error' ?>">
            <?= $mensaje ?>
        </div>
    <?php endif; ?>

    <section class="form-section">
        <h2>Imagen representativa para la sección de perforaciones</h2>

        <?php if ($imagen_actual): ?>
            <div class="current-image">
                <p>Imagen actual:</p>
                <img src="<?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($imagen_actual) ?>" alt="Perforaciones" style="max-width: 300px; border: 1px solid #ddd;">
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