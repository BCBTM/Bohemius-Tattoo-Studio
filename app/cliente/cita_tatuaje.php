<?php
// /app/cliente/cita_tatuaje.php
// Este archivo se incluye desde nueva_cita.php, pero si se llama directamente (por error), redirigir.
if (!isset($conn)) {
    require_once __DIR__ . '/../../config.php';
    require_once ROOT_PATH . '/backend/conexion.php';
    session_start();
}

// Recuperar datos previos de sesión si existen
$datos_previos = $_SESSION['cita_datos'] ?? [];
$error = $_SESSION['cita_error'] ?? '';

// Limpiar sesión para que no se muestren permanentemente
unset($_SESSION['cita_datos']);
unset($_SESSION['cita_error']);

// Obtener residentes (solo tatuadores o ambos)
$residentes = $conn->query("
    SELECT r.id as residente_id, u.nombre, r.especialidad
    FROM usuarios u
    INNER JOIN residentes r ON u.id = r.usuario_id
    WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Tatuador', 'Ambos')
    ORDER BY u.nombre
");

// Obtener medidas, zonas y dificultades
$medidas = $conn->query("SELECT id, nombre FROM medidas_tatuaje ORDER BY orden");
$zonas = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY tipo_zona, orden");
$dificultades = $conn->query("SELECT id, nombre, nivel FROM dificultades_tatuaje ORDER BY nivel");
?>

<div class="formulario-cita">
    <h2>Solicitar cita para Tatuaje</h2>

    <?php if ($error): ?>
        <div class="alert alert-error" style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="tatuaje">
        <input type="hidden" name="diseno_id" value="<?= htmlspecialchars($datos_previos['diseno_id'] ?? '') ?>">

        <!-- Residente -->
        <div class="form-group">
            <label>Residente:</label>
            <select name="residente_id" required>
                <option value="">-- Selecciona un residente --</option>
                <?php while ($r = $residentes->fetch_assoc()): ?>
                    <option value="<?= $r['residente_id'] ?>" 
                        <?= (isset($datos_previos['residente_id']) && $datos_previos['residente_id'] == $r['residente_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Medida -->
        <div class="form-group">
            <label>Medida:</label>
            <select name="medida_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($m = $medidas->fetch_assoc()): ?>
                    <option value="<?= $m['id'] ?>" 
                        <?= (isset($datos_previos['medida_id']) && $datos_previos['medida_id'] == $m['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Zona del cuerpo -->
        <div class="form-group">
            <label>Zona del cuerpo:</label>
            <select name="zona_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($z = $zonas->fetch_assoc()): ?>
                    <option value="<?= $z['id'] ?>" 
                        <?= (isset($datos_previos['zona_id']) && $datos_previos['zona_id'] == $z['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($z['nombre']) ?> (<?= $z['tipo_zona'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Grado de dificultad -->
        <div class="form-group">
            <label>Grado de dificultad:</label>
            <select name="dificultad_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($d = $dificultades->fetch_assoc()): ?>
                    <option value="<?= $d['id'] ?>" 
                        <?= (isset($datos_previos['dificultad_id']) && $datos_previos['dificultad_id'] == $d['id']) ? 'selected' : '' ?>>
                        Nivel <?= $d['nivel'] ?> - <?= htmlspecialchars($d['nombre']) ?>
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

        <!-- Descripción / idea -->
        <div class="form-group">
            <label>Descripción de la idea:</label>
            <textarea name="descripcion" rows="4"><?= htmlspecialchars($datos_previos['descripcion'] ?? '') ?></textarea>
        </div>

        <!-- Archivos adjuntos -->
        <div class="form-group">
            <label>Adjuntar imágenes (opcional, máximo 5):</label>
            <input type="file" name="archivos[]" multiple accept="image/*">
            <small>Puedes subir hasta 5 imágenes.</small>
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>