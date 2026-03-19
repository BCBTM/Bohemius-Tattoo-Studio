<?php
// /app/admin/cuidados.php
require_once __DIR__ . '/../../config.php';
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
            $tipo = $_POST['tipo'];
            $titulo = trim($_POST['titulo']);
            $contenido = trim($_POST['contenido']);
            $stmt = $conn->prepare("INSERT INTO contenido_cuidados (tipo, titulo, contenido) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $tipo, $titulo, $contenido);
            if ($stmt->execute()) {
                $mensaje = "Sección de cuidados agregada.";
            } else {
                $mensaje = "Error: " . $stmt->error;
            }
            $stmt->close();
        } elseif ($_POST['accion'] === 'editar') {
            $id = intval($_POST['id']);
            $tipo = $_POST['tipo'];
            $titulo = trim($_POST['titulo']);
            $contenido = trim($_POST['contenido']);
            $stmt = $conn->prepare("UPDATE contenido_cuidados SET tipo = ?, titulo = ?, contenido = ? WHERE id = ?");
            $stmt->bind_param("sssi", $tipo, $titulo, $contenido, $id);
            if ($stmt->execute()) {
                $mensaje = "Sección actualizada.";
            } else {
                $mensaje = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        header("Location: cuidados.php?mensaje=" . urlencode($mensaje));
        exit;
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM contenido_cuidados WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Sección eliminada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: cuidados.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Obtener todos los cuidados, ordenados por tipo y luego por ID (o título)
$result = $conn->query("SELECT * FROM contenido_cuidados ORDER BY tipo, id");
$cuidados = $result->fetch_all(MYSQLI_ASSOC);

// Separar por tipo para mostrarlos en pestañas o secciones
$cuidados_tatuaje = array_filter($cuidados, fn($c) => $c['tipo'] == 'Tatuaje');
$cuidados_perforacion = array_filter($cuidados, fn($c) => $c['tipo'] == 'Perforación');

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Gestión de Cuidados</h1>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- Formulario para agregar nueva sección -->
    <section class="form-section">
        <h2>Agregar nueva sección de cuidados</h2>
        <form method="POST" class="form-grid">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-group">
                <label>Tipo:</label>
                <select name="tipo" required>
                    <option value="Tatuaje">Tatuaje</option>
                    <option value="Perforación">Perforación</option>
                </select>
            </div>
            <div class="form-group">
                <label>Título:</label>
                <input type="text" name="titulo" placeholder="Ej: Instrucciones post tatuaje" required>
            </div>
            <div class="form-group full-width">
                <label>Contenido (puedes usar saltos de línea):</label>
                <textarea name="contenido" rows="8" required></textarea>
            </div>
            <button type="submit" class="btn">Guardar sección</button>
        </form>
    </section>

    <!-- Listado de cuidados para Tatuajes -->
    <section class="list-section">
        <h2>Cuidados para Tatuajes</h2>
        <?php if (empty($cuidados_tatuaje)): ?>
            <p>No hay secciones para tatuajes.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Contenido (resumen)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cuidados_tatuaje as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['titulo']) ?></td>
                        <td><?= nl2br(htmlspecialchars(substr($c['contenido'], 0, 100) . (strlen($c['contenido']) > 100 ? '...' : ''))) ?></td>
                        <td>
                            <a href="?editar=<?= $c['id'] ?>" class="btn-small">Editar</a>
                            <a href="?eliminar=<?= $c['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar esta sección?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <!-- Listado de cuidados para Perforaciones -->
    <section class="list-section">
        <h2>Cuidados para Perforaciones</h2>
        <?php if (empty($cuidados_perforacion)): ?>
            <p>No hay secciones para perforaciones.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Contenido (resumen)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cuidados_perforacion as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['titulo']) ?></td>
                        <td><?= nl2br(htmlspecialchars(substr($c['contenido'], 0, 100) . (strlen($c['contenido']) > 100 ? '...' : ''))) ?></td>
                        <td>
                            <a href="?editar=<?= $c['id'] ?>" class="btn-small">Editar</a>
                            <a href="?eliminar=<?= $c['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar esta sección?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <?php
    // Formulario de edición si se solicita
    if (isset($_GET['editar'])):
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT * FROM contenido_cuidados WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $c = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($c):
    ?>
    <section class="form-section">
        <h2>Editar sección</h2>
        <form method="POST" class="form-grid">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <div class="form-group">
                <label>Tipo:</label>
                <select name="tipo" required>
                    <option value="Tatuaje" <?= $c['tipo'] == 'Tatuaje' ? 'selected' : '' ?>>Tatuaje</option>
                    <option value="Perforación" <?= $c['tipo'] == 'Perforación' ? 'selected' : '' ?>>Perforación</option>
                </select>
            </div>
            <div class="form-group">
                <label>Título:</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($c['titulo']) ?>" required>
            </div>
            <div class="form-group full-width">
                <label>Contenido:</label>
                <textarea name="contenido" rows="8" required><?= htmlspecialchars($c['contenido']) ?></textarea>
            </div>
            <button type="submit" class="btn">Actualizar</button>
            <a href="cuidados.php" class="btn-cancel">Cancelar</a>
        </form>
    </section>
    <?php endif; endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>