<?php
// /app/admin/servicios/perforaciones_zonas.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$mensaje = '';

// Procesar formulario de agregar/editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'agregar') {
            $nombre = trim($_POST['nombre']);
            $precio = floatval($_POST['precio']);
            $descripcion = trim($_POST['descripcion'] ?? '');
            $orden = intval($_POST['orden']);
            $stmt = $conn->prepare("INSERT INTO zonas_perforacion (nombre, precio, descripcion, orden) VALUES (?, ?, ?, ?)");
            if (!$stmt) die("Error en prepare: " . $conn->error);
            $stmt->bind_param("sdsi", $nombre, $precio, $descripcion, $orden);
            if ($stmt->execute()) {
                $mensaje = "Zona agregada correctamente.";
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
            $stmt = $conn->prepare("UPDATE zonas_perforacion SET nombre = ?, precio = ?, descripcion = ?, orden = ? WHERE id = ?");
            if (!$stmt) die("Error en prepare: " . $conn->error);
            $stmt->bind_param("sdsii", $nombre, $precio, $descripcion, $orden, $id);
            if ($stmt->execute()) {
                $mensaje = "Zona actualizada.";
            } else {
                $mensaje = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        header("Location: perforaciones_zonas.php?mensaje=" . urlencode($mensaje));
        exit;
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM zonas_perforacion WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Zona eliminada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: perforaciones_zonas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Obtener todas las zonas
$result = $conn->query("SELECT * FROM zonas_perforacion ORDER BY orden");
$zonas = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Gestión de Zonas de Perforación</h1>
        <a href="perforaciones.php" class="btn-volver">← Volver a Perforaciones</a>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- Formulario para agregar -->
    <section class="form-section">
        <h2>Agregar nueva zona</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Precio base ($):</label>
                <input type="number" step="0.01" name="precio" required>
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
        <h2>Zonas actuales</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Descripción</th>
                    <th>Orden</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($zonas as $z): ?>
                <tr>
                    <td><?= htmlspecialchars($z['nombre']) ?></td>
                    <td>$<?= number_format($z['precio'], 2) ?></td>
                    <td><?= htmlspecialchars($z['descripcion'] ?? '') ?></td>
                    <td><?= $z['orden'] ?></td>
                    <td>
                        <a href="?editar=<?= $z['id'] ?>" class="btn-small">Editar</a>
                        <a href="?eliminar=<?= $z['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar esta zona?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <?php if (isset($_GET['editar'])): 
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT * FROM zonas_perforacion WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $z = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($z):
    ?>
    <section class="form-section">
        <h2>Editar zona</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $z['id'] ?>">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($z['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label>Precio base ($):</label>
                <input type="number" step="0.01" name="precio" value="<?= $z['precio'] ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción:</label>
                <textarea name="descripcion" rows="2"><?= htmlspecialchars($z['descripcion'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Orden:</label>
                <input type="number" name="orden" value="<?= $z['orden'] ?>" required>
            </div>
            <button type="submit" class="btn">Actualizar</button>
            <a href="perforaciones_zonas.php" class="btn-cancel">Cancelar</a>
        </form>
    </section>
    <?php endif; endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>