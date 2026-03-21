<?php
// /app/admin/editar_descripcion.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

// Incluir conexión a la base de datos
require_once ROOT_PATH . '/backend/conexion.php';

// Obtener los valores actuales de misión y visión desde la BD
$stmt = $conn->prepare("SELECT mision, vision FROM info_estudio WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$info = $result->fetch_assoc();
$stmt->close();

// Asignar valores por defecto si no hay registro (por si acaso)
$mision = $info['mision'] ?? '';
$vision = $info['vision'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Descripción - Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
</head>
<body>
    <?php include ROOT_PATH . '/includes/header.php'; ?>

    <div class="admin-container">
        <h1>Actualizar Misión y Visión</h1>

        <form action="guardar_descripcion.php" method="POST">
            <div class="form-group">
                <label for="mision">Misión:</label>
                <textarea name="mision" id="mision" rows="5" required><?= htmlspecialchars($mision) ?></textarea>
            </div>
            <div class="form-group">
                <label for="vision">Visión:</label>
                <textarea name="vision" id="vision" rows="5" required><?= htmlspecialchars($vision) ?></textarea>
            </div>
            <button type="submit" class="btn">Guardar cambios</button>
        </form>

        <p><a href="javascript:history.back()" class="btn-volver">← Volver</a></p>
    </div>

    <?php include ROOT_PATH . '/includes/footer.php'; ?>
</body>
</html>