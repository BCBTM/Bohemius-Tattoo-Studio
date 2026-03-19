<?php
// /app/cliente/cita_tatuaje.php
// Este archivo se incluye desde nueva_cita.php, ya tenemos la sesión y conexión.

// Obtener residentes (tatuadores o ambos)
$residentes = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                            FROM usuarios u 
                            INNER JOIN residentes r ON u.id = r.usuario_id 
                            WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Tatuador', 'Ambos')
                            ORDER BY u.nombre");

// Obtener medidas, zonas y dificultades
$medidas = $conn->query("SELECT id, nombre FROM medidas_tatuaje ORDER BY orden");
$zonas = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY tipo_zona, orden");
$dificultades = $conn->query("SELECT id, nombre, nivel FROM dificultades_tatuaje ORDER BY nivel");

// Valores desde GET (para rellenar después de un error)
$selected_residente = isset($_GET['residente_id']) ? intval($_GET['residente_id']) : ($residente_pre ?? 0);
$selected_medida = isset($_GET['medida_id']) ? intval($_GET['medida_id']) : 0;
$selected_zona = isset($_GET['zona_id']) ? intval($_GET['zona_id']) : 0;
$selected_dificultad = isset($_GET['dificultad_id']) ? intval($_GET['dificultad_id']) : 0;
$fecha_value = isset($_GET['fecha_deseada']) ? $_GET['fecha_deseada'] : '';
$hora_value = isset($_GET['hora_deseada']) ? $_GET['hora_deseada'] : '';
$descripcion_value = isset($_GET['descripcion']) ? urldecode($_GET['descripcion']) : '';
?>

<div class="formulario-cita">
    <h2>Solicitar cita para Tatuaje</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="tatuaje">
        <input type="hidden" name="diseno_id" value="<?= $diseno_id ?? '' ?>">

        <!-- Residente -->
        <div class="form-group">
            <label>Residente:</label>
            <?php if ($residente_pre): ?>
                <?php
                $stmt = $conn->prepare("SELECT u.nombre FROM residentes r JOIN usuarios u ON r.usuario_id = u.id WHERE r.id = ?");
                $stmt->bind_param("i", $residente_pre);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                ?>
                <p><strong><?= htmlspecialchars($res['nombre'] ?? '') ?></strong> (preseleccionado)</p>
                <input type="hidden" name="residente_id" value="<?= $residente_pre ?>">
            <?php else: ?>
                <select name="residente_id" required>
                    <option value="">-- Selecciona un residente --</option>
                    <?php while ($r = $residentes->fetch_assoc()): ?>
                        <option value="<?= $r['residente_id'] ?>" <?= ($selected_residente == $r['residente_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>
        </div>

        <!-- Medida -->
        <div class="form-group">
            <label>Medida:</label>
            <select name="medida_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($m = $medidas->fetch_assoc()): ?>
                    <option value="<?= $m['id'] ?>" <?= ($selected_medida == $m['id']) ? 'selected' : '' ?>>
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
                    <option value="<?= $z['id'] ?>" <?= ($selected_zona == $z['id']) ? 'selected' : '' ?>>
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
                    <option value="<?= $d['id'] ?>" <?= ($selected_dificultad == $d['id']) ? 'selected' : '' ?>>
                        Nivel <?= $d['nivel'] ?> - <?= htmlspecialchars($d['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" min="<?= date('Y-m-d') ?>" value="<?= $fecha_value ?>" required>
        </div>

        <!-- Hora deseada -->
        <div class="form-group">
            <label>Hora deseada (opcional):</label>
            <input type="time" name="hora_deseada" value="<?= $hora_value ?>" required>
        </div>

        <!-- Descripción -->
        <div class="form-group">
            <label>Descripción de la idea:</label>
            <textarea name="descripcion" rows="4" placeholder="Cuéntanos tu idea, referencias, etc."><?= htmlspecialchars($descripcion_value) ?></textarea>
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