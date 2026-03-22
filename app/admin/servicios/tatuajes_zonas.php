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
    $tipo_zona = $_POST['tipo_zona'];
    $stmt = $conn->prepare("INSERT INTO zonas_tatuaje (nombre, tipo_zona) VALUES (?, ?)");
    $stmt->bind_param("ss", $nombre, $tipo_zona);
    if ($stmt->execute()) {
        $mensaje = "Zona agregada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_zonas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Editar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $tipo_zona = $_POST['tipo_zona'];
    $stmt = $conn->prepare("UPDATE zonas_tatuaje SET nombre = ?, tipo_zona = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nombre, $tipo_zona, $id);
    if ($stmt->execute()) {
        $mensaje = "Zona actualizada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_zonas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Eliminar
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM zonas_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Zona eliminada.";
    } else {
        $mensaje = "Error: " . $conn->error;
    }
    $stmt->close();
    header("Location: tatuajes_zonas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// Obtener todas las zonas
$result = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY FIELD(tipo_zona, 'A','B','C'), id");
$zonas = $result->fetch_all(MYSQLI_ASSOC);
$agrupadas = [];
foreach ($zonas as $z) {
    $agrupadas[$z['tipo_zona']][] = $z;
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Zonas del Cuerpo</h1>
        <a href="<?= BASE_URL ?>/app/admin/servicios/tatuajes.php" class="btn-volver">← Volver</a>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- Formulario agregar -->
    <section class="form-section">
        <h2>Agregar nueva zona</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="agregar">
            <div class="form-group">
                <label>Tipo:</label>
                <select name="tipo_zona" required>
                    <option value="A">Tipo A - Fácil</option>
                    <option value="B">Tipo B - Intermedia</option>
                    <option value="C">Tipo C - Compleja</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <button type="submit" class="btn">Guardar</button>
        </form>
    </section>

    <!-- Listado agrupado -->
    <section class="list-section">
        <h2>Zonas actuales</h2>
        <?php foreach (['A', 'B', 'C'] as $tipo): ?>
            <?php if (isset($agrupadas[$tipo])): ?>
                <h3>Tipo <?= $tipo ?> - <?= $tipo == 'A' ? 'Fácil' : ($tipo == 'B' ? 'Intermedia' : 'Compleja') ?></h3>
                <table class="table">
                    <thead>
                        <tr><th>Nombre</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($agrupadas[$tipo] as $z): ?>
                        <tr>
                            <td><?= htmlspecialchars($z['nombre']) ?></td>
                            <td>
                                <a href="?editar=<?= $z['id'] ?>" class="btn-small">Editar</a>
                                <a href="?eliminar=<?= $z['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>

    <?php if (isset($_GET['editar'])): 
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT nombre, tipo_zona FROM zonas_tatuaje WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $z = $res->fetch_assoc();
        $stmt->close();
        if ($z):
    ?>
    <section class="form-section">
        <h2>Editar zona</h2>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="form-group">
                <label>Tipo:</label>
                <select name="tipo_zona" required>
                    <option value="A" <?= $z['tipo_zona']=='A'?'selected':'' ?>>Tipo A - Fácil</option>
                    <option value="B" <?= $z['tipo_zona']=='B'?'selected':'' ?>>Tipo B - Intermedia</option>
                    <option value="C" <?= $z['tipo_zona']=='C'?'selected':'' ?>>Tipo C - Compleja</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($z['nombre']) ?>" required>
            </div>
            <button type="submit" class="btn">Actualizar</button>
            <a href="tatuajes_zonas.php" class="btn-cancel">Cancelar</a>
        </form>
    </section>
    <?php endif; endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>