<?php
// /app/admin/servicios/tatuajes.php
require_once __DIR__ . '/../../../config.php';
session_start();

// Verificar que sea administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <h1>Gestión de Tatuajes</h1>
    
    <div class="cards-grid">
        <!-- Medidas -->
        <div class="card">
            <h2>📏 Medidas</h2>
            <p>Administra las medidas disponibles para tatuajes (Mini, Pequeño, Mediano, etc.)</p>
            <a href="tatuajes_medidas.php" class="btn">Gestionar medidas</a>
        </div>
        
        <!-- Zonas del cuerpo -->
        <div class="card">
            <h2>📍 Zonas del cuerpo</h2>
            <p>Administra las zonas (Tipo A, B, C) y sus descripciones.</p>
            <a href="tatuajes_zonas.php" class="btn">Gestionar zonas</a>
        </div>
        
        <!-- Grados de dificultad -->
        <div class="card">
            <h2>⚡ Grados de dificultad</h2>
            <p>Administra los niveles (Básico, Intermedio, Avanzado, Complejo).</p>
            <a href="tatuajes_dificultades.php" class="btn">Gestionar dificultades</a>
        </div>
        
        <!-- Imagen (opcional) -->
        <div class="card">
            <h2>🖼️ Imagen representativa</h2>
            <p>Actualiza la imagen que se muestra en la sección de tatuajes.</p>
            <a href="tatuajes_imagen.php" class="btn">Subir imagen</a>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>