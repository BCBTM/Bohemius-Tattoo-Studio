<?php
// /app/admin/servicios/tatuajes_medidas.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Procesar formulario de agregar/editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'agregar') {
            $nombre = trim($_POST['nombre']);
            $descripcion = trim($_POST['descripcion']);
            $orden = intval($_POST['orden']);
            $stmt = $conn->prepare("INSERT INTO medidas_tatuaje (nombre, descripcion, orden) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $nombre, $descripcion, $orden);
            $stmt->execute();
            $stmt->close();
        } elseif ($_POST['accion'] === 'editar') {
            $id = intval($_POST['id']);
            $nombre = trim($_POST['nombre']);
            $descripcion = trim($_POST['descripcion']);
            $orden = intval($_POST['orden']);
            $stmt = $conn->prepare("UPDATE medidas_tatuaje SET nombre = ?, descripcion = ?, orden = ? WHERE id = ?");
            $stmt->bind_param("ssii", $nombre, $descripcion, $orden, $id);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: tatuajes_medidas.php");
        exit;
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM medidas_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: tatuajes_medidas.php");
    exit;
}

// Obtener todas las medidas
$result = $conn->query("SELECT * FROM medidas_tatuaje ORDER BY orden");
$medidas = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <h1>Gestión de Medidas</h1>
    <a href="tatuajes.php" class="btn-volver">← Volver a Tatuajes</a>
    <!-- Formulario para agregar nueva medida -->
    <section class="form-section">
        <h2>Agregar nueva medida</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="agregar">
            <div>
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div>
                <label>Descripción:</label>
                <textarea name="descripcion" rows="2"></textarea>
            </div>
            <div>
                <label>Orden:</label>
                <input type="number" name="orden" value="0" required>
            </div>
            <button type="submit">Guardar</button>
        </form>
    </section>

    <!-- Listado de medidas existentes -->
    <section class="list-section">
        <h2>Medidas actuales</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Orden</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medidas as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['nombre']) ?></td>
                    <td><?= htmlspecialchars($m['descripcion']) ?></td>
                    <td><?= $m['orden'] ?></td>
                    <td>
                        <a href="?editar=<?= $m['id'] ?>" class="btn-small">✏️</a>
                        <a href="?eliminar=<?= $m['id'] ?>" class="btn-small" onclick="return confirm('¿Eliminar?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <?php
    // Si hay parámetro 'editar', mostrar formulario de edición
    if (isset($_GET['editar'])):
        $id = intval($_GET['editar']);
        $stmt = $conn->prepare("SELECT * FROM medidas_tatuaje WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $medida = $result->fetch_assoc();
        $stmt->close();
        if ($medida):
    ?>
    <section class="form-section">
        <h2>Editar medida</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $medida['id'] ?>">
            <div>
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($medida['nombre']) ?>" required>
            </div>
            <div>
                <label>Descripción:</label>
                <textarea name="descripcion" rows="2"><?= htmlspecialchars($medida['descripcion']) ?></textarea>
            </div>
            <div>
                <label>Orden:</label>
                <input type="number" name="orden" value="<?= $medida['orden'] ?>" required>
            </div>
            <button type="submit">Actualizar</button>
            <a href="tatuajes_medidas.php">Cancelar</a>
        </form>
    </section>
    <?php
        endif;
    endif;
    ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>