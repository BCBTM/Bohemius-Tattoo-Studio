<?php
// /app/admin/servicios/perforaciones_materiales.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'agregar') {
            $nombre = trim($_POST['nombre']);
            $precio = floatval($_POST['precio']);
            $descripcion = trim($_POST['descripcion'] ?? '');
            $orden = intval($_POST['orden']);
            $stmt = $conn->prepare("INSERT INTO materiales_perforacion (nombre, precio, descripcion, orden) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sdsi", $nombre, $precio, $descripcion, $orden);
            if ($stmt->execute()) {
                $mensaje = "Material agregado.";
            } else {
                $mensaje = "Error: " . $stmt->error;
            }
            $stmt->close();
        } elseif ($_POST['accion'] === 'editar') {
            $id = intval($_POST['id']);
            $nombre = trim($_POST['nombre']);
            $precio = floatval($_POST['precio']);
            $descripcion = trim($_POST['descripcion'] ?? '');
            $orden = intval($_POST['orden']);
            $stmt = $conn->prepare("UPDATE materiales_perforacion SET nombre = ?, precio = ?, descripcion = ?, orden = ? WHERE id = ?");
            $stmt->bind_param("sdsii", $nombre, $precio, $descripcion, $orden, $id);
            if ($stmt->execute()) {
                $mensaje = "Material actualizado.";
            } else {
                $mensaje = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        header("Location: perforaciones_materiales.php?mensaje=" . urlencode($mensaje));
        exit;
    }
}

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM materiales_perforacion WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Material eliminado.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: perforaciones_materiales.php?mensaje=" . urlencode($mensaje));
    exit;
}

$result = $conn->query("SELECT * FROM materiales_perforacion ORDER BY orden");
$materiales = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Gestión de Materiales para Perforación</h1>
        <a href="perforaciones.php" class="btn-volver">← Volver a Perforaciones</a>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- Formulario agregar -->
    <section class="form-section">
        <h2>Agregar nuevo material</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Precio adicional ($):</label>
                <input type="number" step="0.01" name="precio" value="0.00" required>
            </div>
            <div class="form-group">
                <label>Descripción (opcional):</label>
                <textarea name="descripcion" rows="2"></textarea>
            </div>
            <div class="form-group">
                <label>Orden:</label>
                <input type="number" name="orden" value="0" required>
            </div>
            <button type="submit" class="btn">Guardar</button>
        </form>
    </section>

    <!-- Listado -->
    <section class="list-section">
        <h2>Materiales actuales</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio adicional</th>
                    <th>Descripción</th>
                    <th>Orden</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materiales as $m): ?>
                <tr>
                    <td><?= htmlspecialchars($m['nombre']) ?></td>
                    <td>$<?= number_format($m['precio'], 2) ?></td>
                    <td><?= htmlspecialchars($m['descripcion'] ?? '') ?></td>
                    <td><?= $m['orden'] ?></td>
                    <td>
                        <a href="?editar=<?= $m['id'] ?>" class="btn-small">Editar</a>
                        <a href="?eliminar=<?= $m['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar este material?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <?php if (isset($_GET['editar'])): 
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT * FROM materiales_perforacion WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $m = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($m):
    ?>
    <section class="form-section">
        <h2>Editar material</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $m['id'] ?>">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($m['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label>Precio adicional ($):</label>
                <input type="number" step="0.01" name="precio" value="<?= $m['precio'] ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción:</label>
                <textarea name="descripcion" rows="2"><?= htmlspecialchars($m['descripcion'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Orden:</label>
                <input type="number" name="orden" value="<?= $m['orden'] ?>" required>
            </div>
            <button type="submit" class="btn">Actualizar</button>
            <a href="perforaciones_materiales.php" class="btn-cancel">Cancelar</a>
        </form>
    </section>
    <?php endif; endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>