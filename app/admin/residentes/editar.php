<?php
// /app/admin/residentes/editar.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Obtener datos del residente (incluyendo cuenta_pago)
$stmt = $conn->prepare("SELECT u.id, u.nombre, u.email, u.telefono,
                               r.especialidad, r.descripcion, r.instagram, r.facebook, r.cuenta_pago
                        FROM usuarios u
                        INNER JOIN residentes r ON u.id = r.usuario_id
                        WHERE u.id = ? AND u.rol_id = 2");
$stmt->bind_param("i", $id);
$stmt->execute();
$residente = $stmt->get_result()->fetch_assoc();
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
        <a href="index.php" class="btn-volver">← Volver al listado</a>
    </div>

    <form action="guardar.php" method="POST" class="formulario">
        <input type="hidden" name="id" value="<?= $residente['id'] ?>">
        <input type="hidden" name="accion" value="editar">

        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($residente['nombre']) ?>" required>
        </div>

        <div class="form-group">
            <label>Correo electrónico:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($residente['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Teléfono (opcional):</label>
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
            <label>Cuenta para pagos (datos bancarios):</label>
            <textarea name="cuenta_pago" rows="3" placeholder="Ej: Banco X, cuenta: 123456789, CLABE: ..."><?= htmlspecialchars($residente['cuenta_pago'] ?? '') ?></textarea>
            <small>Esta información se mostrará al cliente cuando deba realizar el anticipo.</small>
        </div>

        <div class="form-group">
            <label>Instagram (opcional):</label>
            <input type="url" name="instagram" value="<?= htmlspecialchars($residente['instagram'] ?? '') ?>" placeholder="https://instagram.com/usuario">
        </div>

        <div class="form-group">
            <label>Facebook (opcional):</label>
            <input type="url" name="facebook" value="<?= htmlspecialchars($residente['facebook'] ?? '') ?>" placeholder="https://facebook.com/usuario">
        </div>

        <button type="submit" class="btn">Guardar cambios</button>
        <a href="index.php" class="btn-cancel">Cancelar</a>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>