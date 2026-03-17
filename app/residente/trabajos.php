<?php
// /app/residente/trabajos.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea residente
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener el ID del residente a partir del usuario logueado
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$residente_id = $residente['id'];
$stmt->close();

// Obtener todos los trabajos de este residente
$trabajos = $conn->query("SELECT * FROM trabajos WHERE residente_id = $residente_id ORDER BY fecha_subida DESC");

include ROOT_PATH . '/includes/header.php';
?>

<div class="residente-panel">
    <h1>Mis Trabajos</h1>
    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'ok'): ?>
        <div class="alert alert-success">Trabajo guardado correctamente.</div>
    <?php endif; ?>
    <a href="trabajo_nuevo.php" class="btn">Agregar nuevo trabajo</a>

    <table>
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Título</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($t = $trabajos->fetch_assoc()): ?>
            <tr>
                <td><?= ucfirst($t['tipo']) ?></td>
                <td><?= htmlspecialchars($t['titulo']) ?></td>
                <td><?= date('d/m/Y', strtotime($t['fecha_subida'])) ?></td>
                <td>
                    <a href="trabajo_editar.php?id=<?= $t['id'] ?>">Editar</a>
                    <a href="trabajo_eliminar.php?id=<?= $t['id'] ?>" onclick="return confirm('¿Eliminar este trabajo?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>