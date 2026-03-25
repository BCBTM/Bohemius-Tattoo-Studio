<?php
// /app/cliente/cita_perforacion.php

$residentes_perf = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                                  FROM usuarios u 
                                  INNER JOIN residentes r ON u.id = r.usuario_id 
                                  WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Perforador', 'Ambos')
                                  ORDER BY u.nombre");

$zonas_perf = $conn->query("SELECT id, nombre FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT id, nombre FROM materiales_perforacion ORDER BY orden");

// Valores desde GET
$selected_residente = isset($_GET['residente_id']) ? intval($_GET['residente_id']) : ($residente_pre ?? 0);
$selected_zona_perf = isset($_GET['zona_perforacion_id']) ? intval($_GET['zona_perforacion_id']) : 0;
$selected_material = isset($_GET['material_id']) ? intval($_GET['material_id']) : 0;
$selected_promocion = isset($_GET['promocion_id']) ? intval($_GET['promocion_id']) : 0;
$fecha_value = isset($_GET['fecha_deseada']) ? $_GET['fecha_deseada'] : '';
$hora_value = isset($_GET['hora_deseada']) ? $_GET['hora_deseada'] : '';
$descripcion_value = isset($_GET['descripcion']) ? urldecode($_GET['descripcion']) : '';

// Obtener promociones activas
$promociones = $conn->query("SELECT id, nombre FROM promociones WHERE activo = 1 ORDER BY tipo");
?>

<div class="formulario-cita">
    <h2>Solicitar cita para Perforación</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="perforacion">
        <input type="hidden" name="diseno_id" value="<?= $diseno_id ?? '' ?>">

        <!-- Residente -->
        <div class="form-group">
            <label>Residente:</label>
            <?php if ($residente_pre): ?>
                <p><strong><?= htmlspecialchars($diseno_info['residente_nombre'] ?? $residente_pre) ?></strong> (preseleccionado)</p>
                <input type="hidden" name="residente_id" id="residente_id" value="<?= $residente_pre ?>">
            <?php else: ?>
                <select name="residente_id" id="residente_id" required>
                    <option value="">-- Selecciona un residente --</option>
                    <?php while ($r = $residentes_perf->fetch_assoc()): ?>
                        <option value="<?= $r['residente_id'] ?>" <?= ($selected_residente == $r['residente_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>
        </div>

        <!-- Zona de perforación -->
        <div class="form-group">
            <label>Zona de perforación:</label>
            <select name="zona_perforacion_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($zp = $zonas_perf->fetch_assoc()): ?>
                    <option value="<?= $zp['id'] ?>" <?= ($selected_zona_perf == $zp['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($zp['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Material de la pieza -->
        <div class="form-group">
            <label>Material de la pieza:</label>
            <select name="material_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($mat = $materiales->fetch_assoc()): ?>
                    <option value="<?= $mat['id'] ?>" <?= ($selected_material == $mat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mat['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Promociones (opcional) -->
        <div class="form-group">
            <label>¿Tienes una promoción?</label>
            <select name="promocion_id">
                <option value="">-- Ninguna --</option>
                <?php while ($p = $promociones->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= ($selected_promocion == $p['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" id="fecha_deseada" min="<?= date('Y-m-d') ?>" value="<?= $fecha_value ?>" required>
        </div>

        <!-- Hora deseada -->
        <div class="form-group">
            <label>Hora deseada (10:00 a 22:00):</label>
            <input type="time" name="hora_deseada" id="hora_deseada" min="10:00" max="22:00" value="<?= $hora_value ?>" required>
        </div>

        <!-- Descripción -->
        <div class="form-group">
            <label>Descripción (opcional):</label>
            <textarea name="descripcion" rows="4" placeholder="Detalles adicionales..."><?= htmlspecialchars($descripcion_value) ?></textarea>
        </div>

        <!-- Archivos adjuntos -->
        <div class="form-group">
            <label>Adjuntar imágenes (opcional):</label>
            <input type="file" name="archivos[]" multiple accept="image/*">
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>