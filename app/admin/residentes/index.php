<?php
// /app/admin/residentes/index.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener lista de residentes (solo activos, o todos)
$sql = "SELECT u.id, u.nombre, u.email, u.telefono, u.fecha_registro,
               r.especialidad, r.descripcion, r.instagram, r.facebook, r.twitter, r.activo
        FROM usuarios u
        INNER JOIN residentes r ON u.id = r.usuario_id
        WHERE u.rol_id = 2
        ORDER BY u.fecha_registro DESC";
$result = $conn->query($sql);
$residentes = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Residentes</h1>
        <a href="agregar.php" class="btn">Agregar nuevo</a>
    </div>

    <!-- Campo de búsqueda (opcional) -->
    <div class="search-box">
        <input type="text" id="buscar" placeholder="Buscar residente...">
        <button class="btn-search">Buscar</button>
    </div>

    <!-- Tabla de residentes -->
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Rol</th>
                <th>Fecha de inicio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($residentes as $res): ?>
            <tr>
                <td><?= htmlspecialchars($res['nombre']) ?></td>
                <td><?= htmlspecialchars($res['especialidad']) ?></td>
                <td><?= date('d/m/Y', strtotime($res['fecha_registro'])) ?></td>
                <td>
                    <a href="editar.php?id=<?= $res['id'] ?>" class="btn-small">✏️ Modificar</a>
                    <a href="eliminar.php?id=<?= $res['id'] ?>" class="btn-small" onclick="return confirm('¿Seguro que deseas eliminar este residente?')">🗑️ Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>