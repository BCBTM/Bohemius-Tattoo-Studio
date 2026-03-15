<?php
// /app/admin/servicios/tatuajes_zonas.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$mensaje = '';

// ============================================
// PROCESAR FORMULARIOS POST
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        // AGREGAR
        if ($_POST['accion'] === 'agregar') {
            $nombre = trim($_POST['nombre']);
            $tipo_zona = $_POST['tipo_zona'];
            $orden = intval($_POST['orden']);
            $stmt = $conn->prepare("INSERT INTO zonas_tatuaje (nombre, tipo_zona, orden) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $nombre, $tipo_zona, $orden);
            if ($stmt->execute()) {
                $mensaje = "✅ Zona agregada.";
            } else {
                $mensaje = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
            header("Location: tatuajes_zonas.php?mensaje=" . urlencode($mensaje));
            exit;
        }

        // EDITAR
        if ($_POST['accion'] === 'editar') {
            $id = intval($_POST['id']);
            $nombre = trim($_POST['nombre']);
            $tipo_zona = $_POST['tipo_zona'];
            $orden = intval($_POST['orden']);
            $stmt = $conn->prepare("UPDATE zonas_tatuaje SET nombre = ?, tipo_zona = ?, orden = ? WHERE id = ?");
            $stmt->bind_param("ssii", $nombre, $tipo_zona, $orden, $id);
            if ($stmt->execute()) {
                $mensaje = "✅ Zona actualizada.";
            } else {
                $mensaje = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
            header("Location: tatuajes_zonas.php?mensaje=" . urlencode($mensaje));
            exit;
        }
    }
}

// ============================================
// ELIMINAR
// ============================================
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM zonas_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "✅ Zona eliminada.";
    } else {
        $mensaje = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
    header("Location: tatuajes_zonas.php?mensaje=" . urlencode($mensaje));
    exit;
}

// ============================================
// OBTENER ZONAS
// ============================================
$result = $conn->query("SELECT * FROM zonas_tatuaje ORDER BY FIELD(tipo_zona, 'A','B','C'), orden");
$zonas = $result->fetch_all(MYSQLI_ASSOC);

// Agrupar por tipo
$zonas_agrupadas = [];
foreach ($zonas as $z) {
    $zonas_agrupadas[$z['tipo_zona']][] = $z;
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Zonas del Cuerpo</h1>
        <a href="tatuajes.php" class="btn-volver">← Volver</a>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <!-- ========== FORMULARIO AGREGAR ========== -->
    <section class="form-section">
        <h2>Agregar zona</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="agregar">
            <div><label>Nombre: <input type="text" name="nombre" required></label></div>
            <div><label>Tipo: 
                <select name="tipo_zona">
                    <option value="A">Tipo A (Fácil)</option>
                    <option value="B">Tipo B (Intermedia)</option>
                    <option value="C">Tipo C (Compleja)</option>
                </select>
            </label></div>
            <div><label>Orden: <input type="number" name="orden" value="0"></label></div>
            <button type="submit">Guardar</button>
        </form>
    </section>

    <!-- ========== LISTADO ========== -->
    <section class="list-section">
        <h2>Zonas actuales</h2>
        <?php foreach (['A','B','C'] as $tipo): ?>
            <?php if (!empty($zonas_agrupadas[$tipo])): ?>
                <h3>Tipo <?= $tipo ?></h3>
                <table>
                    <tr><th>ID</th><th>Nombre</th><th>Orden</th><th>Acciones</th></tr>
                    <?php foreach ($zonas_agrupadas[$tipo] as $z): ?>
                        <tr>
                            <td><?= $z['id'] ?></td>
                            <td><?= htmlspecialchars($z['nombre']) ?></td>
                            <td><?= $z['orden'] ?></td>
                            <td>
                                <a href="?editar=<?= $z['id'] ?>">✏️ Editar</a>
                                <a href="?eliminar=<?= $z['id'] ?>" onclick="return confirm('¿Eliminar?')">🗑️ Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>

    <?php
// ... (código anterior)

// Si hay parámetro 'editar', mostrar formulario de edición
if (isset($_GET['editar'])):
    $id = intval($_GET['editar']);
    $stmt = $conn->prepare("SELECT * FROM zonas_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $zona = $result->fetch_assoc();
    $stmt->close();
    if ($zona):
?>
<section class="form-section" id="form-editar">
    <h2>Editar zona</h2>
    <form method="POST" class="form-inline">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= $zona['id'] ?>">
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($zona['nombre']) ?>" required>
        </div>
        <div class="form-group">
            <label>Tipo:</label>
            <select name="tipo_zona" required>
                <option value="A" <?= $zona['tipo_zona'] == 'A' ? 'selected' : '' ?>>Tipo A - Zona Fácil</option>
                <option value="B" <?= $zona['tipo_zona'] == 'B' ? 'selected' : '' ?>>Tipo B - Zona Intermedia</option>
                <option value="C" <?= $zona['tipo_zona'] == 'C' ? 'selected' : '' ?>>Tipo C - Zona Compleja</option>
            </select>
        </div>
        <div class="form-group">
            <label>Orden:</label>
            <input type="number" name="orden" value="<?= $zona['orden'] ?>" required>
        </div>
        <button type="submit" class="btn">Actualizar</button>
        <a href="tatuajes_zonas.php" class="btn-cancel">Cancelar</a>
    </form>
</section>
<?php
    endif;
endif;
?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var formEditar = document.getElementById('form-editar');
    if (formEditar) {
        formEditar.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
});
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>