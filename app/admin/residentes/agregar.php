<?php
// /app/admin/residentes/agregar.php
require_once __DIR__ . '/../../../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <div class="panel-header">
        <h1>Agregar nuevo residente</h1>
        <a href="javascript:history.back()" class="btn-volver">← Volver</a>
    </div>

    <form action="guardar.php" method="POST" class="formulario">
        <input type="hidden" name="accion" value="agregar">

        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="form-group">
            <label>Correo electrónico:</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Contraseña:</label>
            <input type="password" name="password" required>
            <small>Mínimo 6 caracteres</small>
        </div>

        <div class="form-group">
            <label>Teléfono (opcional):</label>
            <input type="text" name="telefono">
        </div>

        <div class="form-group">
            <label>Especialidad:</label>
            <select name="especialidad" required>
                <option value="Tatuador">Tatuador</option>
                <option value="Perforador">Perforador</option>
                <option value="Ambos">Tatuador y Perforador</option>
            </select>
        </div>

        <div class="form-group">
            <label>Presentación / Descripción:</label>
            <textarea name="descripcion" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label>Cuenta para pagos (datos bancarios):</label>
            <textarea name="cuenta_pago" rows="3" placeholder="Ej: Banco X, cuenta: 123456789, CLABE: ..."></textarea>
            <small>Esta información se mostrará al cliente cuando deba realizar el anticipo.</small>
        </div>

        <div class="form-group">
            <label>Instagram (opcional):</label>
            <input type="url" name="instagram" placeholder="https://instagram.com/usuario">
        </div>

        <div class="form-group">
            <label>Facebook (opcional):</label>
            <input type="url" name="facebook" placeholder="https://facebook.com/usuario">
        </div>
        <button type="submit" class="btn">Confirmar</button>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>