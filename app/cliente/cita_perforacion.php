<?php
// /app/cliente/cita_perforacion.php
if (!isset($conn)) {
    require_once __DIR__ . '/../../config.php';
    require_once ROOT_PATH . '/backend/conexion.php';
    session_start();
}

$datos_previos = $_SESSION['cita_datos'] ?? [];
$error = $_SESSION['cita_error'] ?? '';
unset($_SESSION['cita_datos']);
unset($_SESSION['cita_error']);

$residentes_perf = $conn->query("
    SELECT r.id as residente_id, u.nombre, r.especialidad
    FROM usuarios u
    INNER JOIN residentes r ON u.id = r.usuario_id
    WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Perforador', 'Ambos')
    ORDER BY u.nombre
");

$zonas_perf = $conn->query("SELECT id, nombre FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT id, nombre FROM materiales_perforacion ORDER BY orden");
?>

<div class="formulario-cita">
    <h2>Solicitar cita para Perforación</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="perforacion">
        <input type="hidden" name="diseno_id" value="<?= htmlspecialchars($datos_previos['diseno_id'] ?? '') ?>">

        <!-- Residente -->
        <div class="form-group">
            <label>Residente:</label>
            <select name="residente_id" required>
                <option value="">-- Selecciona un residente --</option>
                <?php while ($r = $residentes_perf->fetch_assoc()): ?>
                    <option value="<?= $r['residente_id'] ?>" 
                        <?= (isset($datos_previos['residente_id']) && $datos_previos['residente_id'] == $r['residente_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Zona de perforación -->
        <div class="form-group">
            <label>Zona de perforación:</label>
            <select name="zona_perforacion_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($zp = $zonas_perf->fetch_assoc()): ?>
                    <option value="<?= $zp['id'] ?>" 
                        <?= (isset($datos_previos['zona_perforacion_id']) && $datos_previos['zona_perforacion_id'] == $zp['id']) ? 'selected' : '' ?>>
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
                    <option value="<?= $mat['id'] ?>" 
                        <?= (isset($datos_previos['material_id']) && $datos_previos['material_id'] == $mat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mat['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" 
                   min="<?= date('Y-m-d') ?>" 
                   value="<?= htmlspecialchars($datos_previos['fecha_deseada'] ?? '') ?>" 
                   required>
        </div>

        <!-- Hora deseada (opcional) -->
        <div class="form-group">
            <label>Hora deseada (opcional):</label>
            <input type="time" name="hora_deseada" 
                   value="<?= htmlspecialchars($datos_previos['hora_deseada'] ?? '') ?>">
        </div>

        <!-- Descripción -->
        <div class="form-group">
            <label>Descripción (opcional):</label>
            <textarea name="descripcion" rows="4"><?= htmlspecialchars($datos_previos['descripcion'] ?? '') ?></textarea>
        </div>

        <!-- Archivos adjuntos -->
        <div class="form-group">
            <label>Adjuntar imágenes (opcional):</label>
            <input type="file" name="archivos[]" multiple accept="image/*">
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>