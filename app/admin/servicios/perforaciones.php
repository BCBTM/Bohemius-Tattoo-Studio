<?php
// /app/admin/servicios/perforaciones.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <h1>Gestión de Perforaciones</h1>
    
    <div class="cards-grid">
        <!-- Zonas de perforación -->
        <div class="card">
            <h2>Zonas de perforación</h2>
            <p>Administra las zonas disponibles (lóbulo, hélix, industrial, etc.) y sus precios base.</p>
            <a href="perforaciones_zonas.php" class="btn">Gestionar zonas</a>
        </div>
        
        <!-- Materiales de pieza -->
        <div class="card">
            <h2>Materiales de pieza</h2>
            <p>Administra los materiales (acero quirúrgico, titanio, oro, etc.) y sus precios adicionales.</p>
            <a href="perforaciones_materiales.php" class="btn">Gestionar materiales</a>
        </div>
        
        <!-- Imagen representativa -->
        <div class="card">
            <h2>Imagen representativa</h2>
            <p>Actualiza la imagen que se muestra en la sección de perforaciones.</p>
            <a href="perforaciones_imagen.php" class="btn">Subir imagen</a>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>