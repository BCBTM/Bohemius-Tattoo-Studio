<?php
// /app/cliente/cita_perforacion.php

$residentes_perf = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                                  FROM usuarios u 
                                  INNER JOIN residentes r ON u.id = r.usuario_id 
                                  WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Perforador', 'Ambos')
                                  ORDER BY u.nombre");

$zonas_perf = $conn->query("SELECT id, nombre FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT id, nombre FROM materiales_perforacion ORDER BY orden");
?>

<div class="formulario-cita">
    <h2>Solicitar cita para Perforación</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="perforacion">
        <input type="hidden" name="diseno_id" value="<?= $diseno_id ?? '' ?>">

        <?php if ($residente_pre): ?>
        <input type="hidden" name="residente_id" value="<?= $residente_pre ?>">
        <?php endif; ?>

        <!-- Residente -->
        <div class="form-group">
            <label>Residente:</label>
            <?php if ($residente_pre): ?>
                <?php
                // Obtener nombre del residente a partir de su id (residente.id)
                $stmt = $conn->prepare("SELECT u.nombre FROM residentes r JOIN usuarios u ON r.usuario_id = u.id WHERE r.id = ?");
                $stmt->bind_param("i", $residente_pre);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                ?>
                <p><strong><?= htmlspecialchars($res['nombre'] ?? '') ?></strong> (preseleccionado)</p>
                <input type="hidden" name="residente_id" value="<?= $residente_pre ?>">
            <?php else: ?>
                <?php
                // Consulta corregida: seleccionamos r.id como residente_id
                $residentes_perf = $conn->query("
                    SELECT r.id as residente_id, u.nombre, r.especialidad
                    FROM usuarios u
                    INNER JOIN residentes r ON u.id = r.usuario_id
                    WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Perforador', 'Ambos')
                    ORDER BY u.nombre
                ");
                ?>
                <select name="residente_id" required>
                    <option value="">-- Selecciona un residente --</option>
                    <?php while ($r = $residentes_perf->fetch_assoc()): ?>
                        <option value="<?= $r['residente_id'] ?>"><?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)</option>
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
                    <option value="<?= $zp['id'] ?>"><?= htmlspecialchars($zp['nombre']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Material de la pieza -->
        <div class="form-group">
            <label>Material de la pieza:</label>
            <select name="material_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($mat = $materiales->fetch_assoc()): ?>
                    <option value="<?= $mat['id'] ?>"><?= htmlspecialchars($mat['nombre']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" min="<?= date('Y-m-d') ?>" required>
        </div>

        <!-- Hora deseada (opcional) -->
        <div class="form-group">
            <label>Hora deseada (opcional):</label>
            <input type="time" name="hora_deseada">
        </div>

        <!-- Descripción -->
        <div class="form-group">
            <label>Descripción (opcional):</label>
            <textarea name="descripcion" rows="4" placeholder="Detalles adicionales..."></textarea>
        </div>

        <!-- Archivos adjuntos -->
        <div class="form-group">
            <label>Adjuntar imágenes (opcional):</label>
            <input type="file" name="archivos[]" multiple accept="image/*">
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>