<?php
// /app/cliente/cita_promocion.php

$promociones = $conn->query("SELECT id, nombre, descripcion_corta, precio FROM promociones WHERE activo = 1 ORDER BY tipo, nombre");
$residentes = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                            FROM usuarios u 
                            INNER JOIN residentes r ON u.id = r.usuario_id 
                            WHERE u.rol_id = 2 AND u.activo = 1
                            ORDER BY u.nombre");
?>

<div class="formulario-cita">
    <h2>Solicitar cita con Promoción</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php">
        <input type="hidden" name="servicio" value="promocion">

        <!-- Selección de promoción -->
        <div class="form-group">
            <label>Promoción:</label>
            <select name="promocion_id" required>
                <option value="">-- Selecciona una promoción --</option>
                <?php while ($p = $promociones->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> - $<?= $p['precio'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Residente (opcional según la promoción) -->
        <div class="form-group">
            <label>Residente (opcional):</label>
            <select name="residente_id">
                <option value="">-- Cualquier residente disponible --</option>
                <?php while ($r = $residentes->fetch_assoc()): ?>
                    <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" min="<?= date('Y-m-d') ?>" required>
        </div>

        <!-- Hora deseada -->
        <div class="form-group">
            <label>Hora deseada (opcional):</label>
            <input type="time" name="hora_deseada">
        </div>

        <!-- Descripción -->
        <div class="form-group">
            <label>Comentarios adicionales:</label>
            <textarea name="descripcion" rows="4"></textarea>
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>