<?php
// /app/residente/perfil.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$usuario_id = $_SESSION['usuario_id'];

// Obtener datos actuales
$stmt = $conn->prepare("SELECT u.nombre, u.email, u.telefono,
                               r.especialidad, r.descripcion, r.foto_perfil,
                               r.instagram, r.facebook, r.twitter, r.cuenta_pago
                        FROM usuarios u
                        INNER JOIN residentes r ON u.id = r.usuario_id
                        WHERE u.id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="residente-panel">
    <h1>Editar Perfil</h1>
    <form action="procesar_perfil.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($residente['nombre']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($residente['email']) ?>" required>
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
            <label>Descripción / Biografía:</label>
            <textarea name="descripcion" rows="5"><?= htmlspecialchars($residente['descripcion'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>Cuenta para pagos (datos bancarios):</label>
            <textarea name="cuenta_pago" rows="3" placeholder="Ej: Banco X, cuenta: 123456789, CLABE: ..."><?= htmlspecialchars($residente['cuenta_pago'] ?? '') ?></textarea>
            <small>Esta información se mostrará al cliente cuando deba realizar el anticipo.</small>
        </div>
        <div class="form-group">
            <?php if (!empty($residente['foto_perfil'])): ?>
                <img src="<?= BASE_URL ?>/ver_perfil.php?file=<?= urlencode($residente['foto_perfil']) ?>" alt="Foto de perfil" width="150">
            <?php else: ?>
                <img src="<?= BASE_URL ?>/img/default-avatar.png" alt="Avatar por defecto" width="150">
            <?php endif; ?>
            <input type="file" name="foto" accept="image/*">
            <small>Dejar vacío para mantener la actual.</small>
        </div>
        <div class="form-group">
            <label>Instagram (URL):</label>
            <input type="url" name="instagram" value="<?= htmlspecialchars($residente['instagram'] ?? '') ?>" placeholder="https://instagram.com/usuario">
        </div>
        <div class="form-group">
            <label>Facebook (URL):</label>
            <input type="url" name="facebook" value="<?= htmlspecialchars($residente['facebook'] ?? '') ?>" placeholder="https://facebook.com/usuario">
        </div>
        <button type="submit" class="btn">Guardar cambios</button>
        <a href="index.php" class="btn-cancel">Cancelar</a>
    </form>
</div>
<style> 
.btn-cancel {
    background-color: #000000;
    color: white;
    padding: 10px 20px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s;
}
.btn-cancel:hover {
    background-color: #000000;
}
</style>
<?php include ROOT_PATH . '/includes/footer.php'; ?>