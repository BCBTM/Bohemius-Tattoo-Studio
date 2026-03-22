<?php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$mensaje = '';

// Agregar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = trim($_POST['nombre']);
    $nivel = intval($_POST['nivel']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $stmt = $conn->prepare("INSERT INTO dificultades_tatuaje (nombre, nivel, descripcion) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $nombre, $nivel, $descripcion);
    if ($stmt->execute()) {
        $mensaje = "Dificultad agregada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_dificultades.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Editar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $nivel = intval($_POST['nivel']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $stmt = $conn->prepare("UPDATE dificultades_tatuaje SET nombre = ?, nivel = ?, descripcion = ? WHERE id = ?");
    $stmt->bind_param("sisi", $nombre, $nivel, $descripcion, $id);
    if ($stmt->execute()) {
        $mensaje = "Dificultad actualizada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_dificultades.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Eliminar
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM dificultades_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Dificultad eliminada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_dificultades.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Obtener todas las dificultades
$result = $conn->query("SELECT id, nombre, nivel, descripcion FROM dificultades_tatuaje ORDER BY nivel, id");
$dificultades = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Grados de Dificultad</h1>
        <a href="<?= BASE_URL ?>/app/admin/servicios/tatuajes.php" class="btn-volver">← Volver</a>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- Formulario agregar -->
    <section class="form-section">
        <h2>Agregar nueva dificultad</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-group">
                <label>Nivel (número):</label>
                <input type="number" name="nivel" min="1" required>
            </div>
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
        <h2>Dificultades actuales</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nivel</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dificultades as $d): ?>
                <tr>
                    <td><?= $d['nivel'] ?></td>
                    <td><?= htmlspecialchars($d['nombre']) ?></td>
                    <td><?= htmlspecialchars($d['descripcion'] ?? '') ?></td>
                    <td>
                        <a href="?editar=<?= $d['id'] ?>" class="btn-small">Editar</a>
                        <a href="?eliminar=<?= $d['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <?php if (isset($_GET['editar'])): 
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT nombre, nivel, descripcion FROM dificultades_tatuaje WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $d = $res->fetch_assoc();
        $stmt->close();
        if ($d):
    ?>
    <section class="form-section">
        <h2>Editar dificultad</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="form-group">
                <label>Nivel:</label>
                <input type="number" name="nivel" min="1" value="<?= $d['nivel'] ?>" required>
            </div>
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($d['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción:</label>
                <textarea name="descripcion" rows="2"><?= htmlspecialchars($d['descripcion'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn">Actualizar</button>
            <a href="tatuajes_dificultades.php" class="btn-cancel">Cancelar</a>
        </form>
    </section>
    <?php endif; endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>