<?php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$mensaje = '';

// Agregar nueva medida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $stmt = $conn->prepare("INSERT INTO medidas_tatuaje (nombre, descripcion) VALUES (?, ?)");
    $stmt->bind_param("ss", $nombre, $descripcion);
    if ($stmt->execute()) {
        $mensaje = "Medida agregada correctamente.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_medidas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Editar medida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $stmt = $conn->prepare("UPDATE medidas_tatuaje SET nombre = ?, descripcion = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nombre, $descripcion, $id);
    if ($stmt->execute()) {
        $mensaje = "Medida actualizada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_medidas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Eliminar medida
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM medidas_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Medida eliminada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_medidas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Obtener medidas (ordenadas por ID, que es el orden de creación)
$result = $conn->query("SELECT id, nombre, descripcion FROM medidas_tatuaje ORDER BY id");
$medidas = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Medidas</h1>
        <a href="<?= BASE_URL ?>/app/admin/servicios/tatuajes.php" class="btn-volver">← Volver</a>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- Formulario para agregar -->
    <section class="form-section">
        <h2>Agregar nueva medida</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Descripción (opcional):</label>
                <textarea name="descripcion" rows="2"></textarea>
            </div>
            <button type="submit" class="btn">Guardar</button>
        </form>
    </section>

    <!-- Listado -->
    <section class="list-section">
        <h2>Medidas actuales</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medidas as $m): ?>
                <tr>
                    <td><?= htmlspecialchars($m['nombre']) ?></td>
                    <td><?= htmlspecialchars($m['descripcion'] ?? '') ?></td>
                    <td>
                        <a href="?editar=<?= $m['id'] ?>" class="btn-small">Editar</a>
                        <a href="?eliminar=<?= $m['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <?php if (isset($_GET['editar'])): 
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT nombre, descripcion FROM medidas_tatuaje WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $med = $res->fetch_assoc();
        $stmt->close();
        if ($med):
    ?>
    <section class="form-section">
        <h2>Editar medida</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($med['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción:</label>
                <textarea name="descripcion" rows="2"><?= htmlspecialchars($med['descripcion'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn">Actualizar</button>
            <a href="tatuajes_medidas.php" class="btn-cancel">Cancelar</a>
        </form>
    </section>
    <?php endif; endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>