<?php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener todos los residentes (incluyendo activo)
$sql = "SELECT u.id, u.nombre, u.email, u.telefono, u.activo,
               r.especialidad, r.fecha_inicio
        FROM usuarios u
        INNER JOIN residentes r ON u.id = r.usuario_id
        WHERE u.rol_id = 2
        ORDER BY u.nombre";
$result = $conn->query($sql);
$residentes = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <h1>Residentes</h1>
    <a href="agregar.php" class="btn">Agregar nuevo</a>
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Especialidad</th>
                <th>Fecha de inicio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($residentes as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['nombre']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['especialidad']) ?></td>
                <td><?= $r['fecha_inicio'] ? date('d/m/Y', strtotime($r['fecha_inicio'])) : 'No registrada' ?></td>
                <td><?= $r['activo'] ? 'Activo' : 'Inactivo' ?></td>
                <td>
                    <a href="editar.php?id=<?= $r['id'] ?>">Editar</a>
                    <?php if ($r['activo']): ?>
                        <a href="desactivar.php?id=<?= $r['id'] ?>" onclick="return confirm('¿Desactivar?')">Desactivar</a>
                    <?php else: ?>
                        <span>Inactivo</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>