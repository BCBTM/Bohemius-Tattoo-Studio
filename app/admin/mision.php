<?php
// /app/admin/mision.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

include ROOT_PATH . '/includes/header.php';

// Conexión a la BD (asumiendo que ya tienes $conn en conexion.php)
require_once ROOT_PATH . '/backend/conexion.php';

$mensaje = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mision = trim($_POST['mision'] ?? '');
    $vision = trim($_POST['vision'] ?? '');

    // Actualizar en la base de datos (tabla info_estudio)
    $stmt = $conn->prepare("UPDATE info_estudio SET mision = ?, vision = ? WHERE id = 1");
    $stmt->bind_param("ss", $mision, $vision);
    
    if ($stmt->execute()) {
        $mensaje = '<div class="alert success">Misión y visión actualizadas correctamente.</div>';
    } else {
        $mensaje = '<div class="alert error">Error al actualizar: ' . $conn->error . '</div>';
    }
    $stmt->close();
}

// Obtener los valores actuales
$result = $conn->query("SELECT mision, vision FROM info_estudio WHERE id = 1");
$row = $result->fetch_assoc();
$mision_actual = $row['mision'] ?? '';
$vision_actual = $row['vision'] ?? '';
?>

<div class="admin-container">
    <h1 class="page-title">Actualizar Misión y Visión</h1>
    
    <?= $mensaje ?>
    
    <form method="post" class="admin-form">
        <div class="form-group">
            <label for="mision">Misión:</label>
            <textarea name="mision" id="mision" rows="6" required><?= htmlspecialchars($mision_actual) ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="vision">Visión:</label>
            <textarea name="vision" id="vision" rows="6" required><?= htmlspecialchars($vision_actual) ?></textarea>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-guardar">Guardar cambios</button>
            <a href="<?= BASE_URL ?>/app/admin/index.php" class="btn-volver">Volver al panel</a>
        </div>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>