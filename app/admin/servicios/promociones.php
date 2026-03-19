<?php
// /app/admin/servicios/promociones.php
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
            $tipo = $_POST['tipo'];
            $descripcion_corta = trim($_POST['descripcion_corta'] ?? '');
            $condiciones = trim($_POST['condiciones'] ?? '');
            $precio = !empty($_POST['precio']) ? floatval($_POST['precio']) : null;
            $fecha_inicio = !empty($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
            $fecha_fin = !empty($_POST['fecha_fin']) ? $_POST['fecha_fin'] : null;
            $activo = isset($_POST['activo']) ? 1 : 0;

            $stmt = $conn->prepare("INSERT INTO promociones (nombre, tipo, descripcion_corta, condiciones, precio, fecha_inicio, fecha_fin, activo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) die("Error en prepare: " . $conn->error);
            $stmt->bind_param("ssssdssi", $nombre, $tipo, $descripcion_corta, $condiciones, $precio, $fecha_inicio, $fecha_fin, $activo);
            if ($stmt->execute()) {
                $mensaje = "Promoción agregada correctamente.";
            } else {
                $mensaje = "Error: " . $stmt->error;
            }
            $stmt->close();
        } elseif ($_POST['accion'] === 'editar') {
            $id = intval($_POST['id']);
            $nombre = trim($_POST['nombre']);
            $tipo = $_POST['tipo'];
            $descripcion_corta = trim($_POST['descripcion_corta'] ?? '');
            $condiciones = trim($_POST['condiciones'] ?? '');
            $precio = !empty($_POST['precio']) ? floatval($_POST['precio']) : null;
            $fecha_inicio = !empty($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
            $fecha_fin = !empty($_POST['fecha_fin']) ? $_POST['fecha_fin'] : null;
            $activo = isset($_POST['activo']) ? 1 : 0;

            $stmt = $conn->prepare("UPDATE promociones SET nombre = ?, tipo = ?, descripcion_corta = ?, condiciones = ?, precio = ?, fecha_inicio = ?, fecha_fin = ?, activo = ? WHERE id = ?");
            if (!$stmt) die("Error en prepare: " . $conn->error);
            $stmt->bind_param("ssssdssii", $nombre, $tipo, $descripcion_corta, $condiciones, $precio, $fecha_inicio, $fecha_fin, $activo, $id);
            if ($stmt->execute()) {
                $mensaje = "Promoción actualizada.";
            } else {
                $mensaje = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        header("Location: promociones.php?mensaje=" . urlencode($mensaje));
        exit;
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM promociones WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Promoción eliminada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: promociones.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Obtener todas las promociones
$result = $conn->query("SELECT * FROM promociones ORDER BY tipo, fecha_inicio DESC");
$promociones = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Gestión de Promociones</h1>
        <a href="promociones_imagen.php" class="btn">Subir imagen</a>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- Formulario para agregar -->
    <section class="form-section">
        <h2>Agregar nueva promoción</h2>
        <form method="POST" class="form-grid">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Tipo:</label>
                <select name="tipo" required>
                    <option value="temporada">De Temporada</option>
                    <option value="especial">Especial</option>
                </select>
            </div>
            <div class="form-group">
                <label>Descripción corta:</label>
                <input type="text" name="descripcion_corta" placeholder="Ej: 2x1 en tatuajes">
            </div>
            <div class="form-group full-width">
                <label>Condiciones (texto completo):</label>
                <textarea name="condiciones" rows="4"></textarea>
            </div>
            <div class="form-group">
                <label>Precio (opcional):</label>
                <input type="number" step="0.01" name="precio">
            </div>
            <div class="form-group">
                <label>Fecha inicio:</label>
                <input type="date" name="fecha_inicio">
            </div>
            <div class="form-group">
                <label>Fecha fin:</label>
                <input type="date" name="fecha_fin">
            </div>
            <div class="form-group checkbox">
                <label>
                    <input type="checkbox" name="activo" checked> Activa
                </label>
            </div>
            <button type="submit" class="btn">Guardar promoción</button>
        </form>
    </section>

    <!-- Listado de promociones -->
    <section class="list-section">
        <h2>Promociones actuales</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Desc. corta</th>
                    <th>Precio</th>
                    <th>Fechas</th>
                    <th>Activa</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($promociones as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= $p['tipo'] == 'temporada' ? 'Temporada' : 'Especial' ?></td>
                    <td><?= htmlspecialchars($p['descripcion_corta'] ?? '') ?></td>
                    <td><?= $p['precio'] ? '$' . number_format($p['precio'], 2) : '—' ?></td>
                    <td>
                        <?php if ($p['fecha_inicio'] && $p['fecha_fin']): ?>
                            <?= date('d/m/Y', strtotime($p['fecha_inicio'])) ?> - <?= date('d/m/Y', strtotime($p['fecha_fin'])) ?>
                        <?php elseif ($p['fecha_inicio']): ?>
                            Desde <?= date('d/m/Y', strtotime($p['fecha_inicio'])) ?>
                        <?php elseif ($p['fecha_fin']): ?>
                            Hasta <?= date('d/m/Y', strtotime($p['fecha_fin'])) ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= $p['activo'] ? 'Sí' : 'No' ?></td>
                    <td>
                        <a href="?editar=<?= $p['id'] ?>" class="btn-small">Editar</a>
                        <a href="?eliminar=<?= $p['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar esta promoción?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <?php
    // Formulario de edición
    if (isset($_GET['editar'])):
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT * FROM promociones WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $p = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($p):
    ?>
    <section class="form-section">
        <h2>Editar promoción</h2>
        <form method="POST" class="form-grid">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($p['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label>Tipo:</label>
                <select name="tipo" required>
                    <option value="temporada" <?= $p['tipo'] == 'temporada' ? 'selected' : '' ?>>De Temporada</option>
                    <option value="especial" <?= $p['tipo'] == 'especial' ? 'selected' : '' ?>>Especial</option>
                </select>
            </div>
            <div class="form-group">
                <label>Descripción corta:</label>
                <input type="text" name="descripcion_corta" value="<?= htmlspecialchars($p['descripcion_corta'] ?? '') ?>">
            </div>
            <div class="form-group full-width">
                <label>Condiciones:</label>
                <textarea name="condiciones" rows="4"><?= htmlspecialchars($p['condiciones'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Precio:</label>
                <input type="number" step="0.01" name="precio" value="<?= $p['precio'] ?>">
            </div>
            <div class="form-group">
                <label>Fecha inicio:</label>
                <input type="date" name="fecha_inicio" value="<?= $p['fecha_inicio'] ?>">
            </div>
            <div class="form-group">
                <label>Fecha fin:</label>
                <input type="date" name="fecha_fin" value="<?= $p['fecha_fin'] ?>">
            </div>
            <div class="form-group checkbox">
                <label>
                    <input type="checkbox" name="activo" <?= $p['activo'] ? 'checked' : '' ?>> Activa
                </label>
            </div>
            <button type="submit" class="btn">Actualizar promoción</button>
            <a href="promociones.php" class="btn-cancel">Cancelar</a>
        </form>
    </section>
    <?php endif; endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>