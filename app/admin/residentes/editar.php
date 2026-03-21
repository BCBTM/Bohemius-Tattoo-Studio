<?php
// /app/admin/residentes/editar.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Obtener datos del residente
$stmt = $conn->prepare("SELECT u.id, u.nombre, u.email, u.telefono,
                               r.especialidad, r.descripcion, r.instagram, r.facebook, r.twitter
                        FROM usuarios u
                        INNER JOIN residentes r ON u.id = r.usuario_id
                        WHERE u.id = ? AND u.rol_id = 2");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$stmt->close();

if (!$residente) {
    header("Location: index.php");
    exit;
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Editar residente</h1>
        <a href="javascript:history.back()" class="btn-volver">← Volver</a>
    </div>

    <form action="guardar.php" method="POST" class="formulario">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= $residente['id'] ?>">

        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($residente['nombre']) ?>" required>
        </div>

        <div class="form-group">
            <label>Correo electrónico:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($residente['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Contraseña (dejar en blanco para no cambiar):</label>
            <input type="password" name="password" placeholder="Nueva contraseña">
        </div>

        <div class="form-group">
            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?= htmlspecialchars($residente['telefono'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Especialidad:</label>
            <select name="especialidad" required>
                <option value="Tatuador" <?= $residente['especialidad'] == 'Tatuador' ? 'selected' : '' ?>>Tatuador</option>
                <option value="Perforador" <?= $residente['especialidad'] == 'Perforador' ? 'selected' : '' ?>>Perforador</option>
                <option value="Ambos" <?= $residente['especialidad'] == 'Ambos' ? 'selected' : '' ?>>Tatuador y Perforador</option>
            </select>
        </div>

        <div class="form-group">
            <label>Presentación / Descripción:</label>
            <textarea name="descripcion" rows="4"><?= htmlspecialchars($residente['descripcion'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Instagram:</label>
            <input type="url" name="instagram" value="<?= htmlspecialchars($residente['instagram'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Facebook:</label>
            <input type="url" name="facebook" value="<?= htmlspecialchars($residente['facebook'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Twitter:</label>
            <input type="url" name="twitter" value="<?= htmlspecialchars($residente['twitter'] ?? '') ?>">
        </div>

        <button type="submit" class="btn">Actualizar</button>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>