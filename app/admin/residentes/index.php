<?php
// /app/admin/residentes/index.php
require_once __DIR__ . '/../../../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$buscar = $_GET['buscar'] ?? '';
$buscar = trim($buscar);

// Consulta única con todos los campos necesarios
$sql = "SELECT u.id, u.nombre, u.email, u.telefono, u.fecha_registro, u.activo,
               r.especialidad, r.descripcion, r.instagram, r.facebook, r.fecha_inicio
        FROM usuarios u
        INNER JOIN residentes r ON u.id = r.usuario_id
        WHERE u.rol_id = 2
        ORDER BY u.fecha_registro DESC";

// Aplicar filtro de búsqueda si existe
if (!empty($buscar)) {
    $sql .= " AND u.nombre LIKE ?";
    $stmt = $conn->prepare($sql . " ORDER BY u.nombre");
    $like = "%$buscar%";
    $stmt->bind_param("s", $like);
} else {
    $stmt = $conn->prepare($sql . " ORDER BY u.nombre");
}

$stmt->execute();
$result = $stmt->get_result();
$residentes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Residentes</h1>
        <a href="agregar.php" class="btn">Agregar nuevo</a>
    </div>

    <!-- Campo de búsqueda -->
    <form method="GET" action="" class="search-box">
        <input type="text" name="buscar" id="buscar" placeholder="Buscar residente..." 
               value="<?= htmlspecialchars($buscar) ?>">
        <button type="submit" class="btn-search">Buscar</button>
        <?php if (!empty($buscar)): ?>
            <a href="index.php" class="btn-limpiar">Mostrar todos</a>
        <?php endif; ?>
    </form>

    <!-- Tabla de residentes -->
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Rol</th>
                <th>Fecha de Inicio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($residentes as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['nombre']) ?></td>
                <td><?= htmlspecialchars($r['especialidad']) ?></td>
                <td>
                    <?= !empty($r['fecha_inicio']) ? date('d/m/Y', strtotime($r['fecha_inicio'])) : 'No registrada' ?>
                </td>
                <td>
                    <?php if ($r['activo']): ?>
                        <span class="badge badge-success">Activo</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Inactivo</span>
                    <?php endif; ?>
                </td>                
                <td>
                    <a href="editar.php?id=<?= $r['id'] ?>" class="btn-small">Editar</a>
                    <?php if ($r['activo']): ?>
                        <a href="cambiar_estado.php?id=<?= $r['id'] ?>&accion=desactivar" class="btn-small btn-warning" onclick="return confirm('¿Desactivar este residente? Solo si no tiene citas pendientes.')">Desactivar</a>
                    <?php else: ?>
                        <a href="cambiar_estado.php?id=<?= $r['id'] ?>&accion=activar" class="btn-small btn-success">Activar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>