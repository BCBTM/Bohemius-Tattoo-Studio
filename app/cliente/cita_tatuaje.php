<?php
// /app/cliente/cita_tatuaje.php
// Este archivo se incluye desde nueva_cita.php, ya tenemos la sesión y conexión.

// Obtener residentes que son tatuadores o ambos
$residentes = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                            FROM usuarios u 
                            INNER JOIN residentes r ON u.id = r.usuario_id 
                            WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Tatuador', 'Ambos')
                            ORDER BY u.nombre");

// Obtener medidas, zonas y dificultades para selects
$medidas = $conn->query("SELECT id, nombre FROM medidas_tatuaje ORDER BY orden");
$zonas = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY tipo_zona, orden");
$dificultades = $conn->query("SELECT id, nombre, nivel FROM dificultades_tatuaje ORDER BY nivel");
?>

<div class="formulario-cita">
    <h2>Solicitar cita para Tatuaje</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="tatuaje">
        <input type="hidden" name="diseno_id" value="<?= $diseno_id ?? '' ?>">

        <?php if ($residente_pre): ?>
        <input type="hidden" name="residente_id" value="<?= $residente_pre ?>">
        <?php endif; ?>

        <!-- Residente -->
        <div class="form-group">
            <label>Residente:</label>
            <?php if ($residente_pre): ?>
                <?php
                // Obtener nombre del residente a partir de residente_pre (que es residente.id)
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
                    <?php
                    // Usar la consulta de arriba ($residentes)
                    // Pero como ya la ejecutamos antes, debemos reiniciar el puntero o volver a ejecutarlo
                    $residentes->data_seek(0); // Reinicia el puntero para recorrer de nuevo
                    while ($r = $residentes->fetch_assoc()):
                    ?>
                        <option value="<?= $r['residente_id'] ?>"><?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)</option>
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
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Zona del cuerpo -->
        <div class="form-group">
            <label>Zona del cuerpo:</label>
            <select name="zona_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($z = $zonas->fetch_assoc()): ?>
                    <option value="<?= $z['id'] ?>"><?= htmlspecialchars($z['nombre']) ?> (<?= $z['tipo_zona'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Grado de dificultad -->
        <div class="form-group">
            <label>Grado de dificultad:</label>
            <select name="dificultad_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($d = $dificultades->fetch_assoc()): ?>
                    <option value="<?= $d['id'] ?>">Nivel <?= $d['nivel'] ?> - <?= htmlspecialchars($d['nombre']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" min="<?= date('Y-m-d') ?>" required>
                value="<?= htmlspecialchars($datos_previos['fecha_deseada'] ?? '') ?>" required>
        </div>

        <!-- Hora deseada (opcional) -->
        <div class="form-group">
            <label>Hora deseada (opcional):</label>
            <input type="time" name="hora_deseada">
                value="<?= htmlspecialchars($datos_previos['hora_deseada'] ?? '') ?>" required>
        </div>

        <!-- Descripción / idea -->
        <div class="form-group">
            <label>Descripción de la idea:</label>
            <textarea name="descripcion" rows="4" placeholder="Cuéntanos tu idea, referencias, etc."></textarea>
                value="<?= htmlspecialchars($datos_previos['descripcion'] ?? '') ?>" required>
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