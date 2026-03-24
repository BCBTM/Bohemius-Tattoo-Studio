<?php
// /app/cliente/cita_promocion.php

$promociones = $conn->query("SELECT id, nombre, descripcion_corta, precio FROM promociones WHERE activo = 1 ORDER BY tipo, nombre");
$residentes = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                            FROM usuarios u 
                            INNER JOIN residentes r ON u.id = r.usuario_id 
                            WHERE u.rol_id = 2 AND u.activo = 1
                            ORDER BY u.nombre");

// Valores desde GET
$selected_promocion = isset($_GET['promocion_id']) ? intval($_GET['promocion_id']) : 0;
$selected_residente = isset($_GET['residente_id']) ? intval($_GET['residente_id']) : 0;
$fecha_value = isset($_GET['fecha_deseada']) ? $_GET['fecha_deseada'] : '';
$hora_value = isset($_GET['hora_deseada']) ? $_GET['hora_deseada'] : '';
$descripcion_value = isset($_GET['descripcion']) ? urldecode($_GET['descripcion']) : '';
?>

<div class="formulario-cita">
    <h2>Solicitar cita con Promoción</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php">
        <input type="hidden" name="servicio" value="promocion">

        <!-- Promoción -->
        <div class="form-group">
            <label>Promoción:</label>
            <select name="promocion_id" required>
                <option value="">-- Selecciona una promoción --</option>
                <?php while ($p = $promociones->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= ($selected_promocion == $p['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre']) ?> - $<?= $p['precio'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Residente (opcional) -->
        <div class="form-group">
            <label>Residente (opcional):</label>
            <select name="residente_id" id="residente_id">
                <option value="">-- Cualquier residente disponible --</option>
                <?php while ($r = $residentes->fetch_assoc()): ?>
                    <option value="<?= $r['residente_id'] ?>" <?= ($selected_residente == $r['residente_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" id="fecha_deseada" min="<?= date('Y-m-d') ?>" value="<?= $fecha_value ?>" required>
        </div>

        <!-- Hora deseada (selector personalizado) -->
        <div class="form-group">
            <label>Hora deseada:</label>
            <div id="horas-container" class="horas-grid"></div>
            <input type="hidden" name="hora_deseada" id="hora_deseada" required>
            <div id="horas-loading" style="display:none;">Cargando horarios...</div>
        </div>

        <!-- Descripción -->
        <div class="form-group">
            <label>Comentarios adicionales:</label>
            <textarea name="descripcion" rows="4"><?= htmlspecialchars($descripcion_value) ?></textarea>
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>
