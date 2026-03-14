<?php
// /app/admin/index.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

// Obtener nombre del admin desde la sesión
$nombre = $_SESSION['nombre'] ?? 'Administrador';

// Aquí luego conectaremos con la BD para obtener los textos reales
$mision = "Lorem ipsum dolor sit amet, consectetur adipiscing elit...";
$vision = "Lorem ipsum dolor sit amet, consectetur adipiscing elit...";
$imagen_actual = BASE_URL . "/img/home-default.jpg"; // Ruta de la imagen por defecto

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-home">
    <h1 class="admin-title">Bienvenido, <?= htmlspecialchars($nombre) ?></h1>
    
    <!-- SECCIÓN MISIÓN Y VISIÓN (EDITABLE) -->
    <section class="editable-section">
        <div class="section-header">
            <h2>Misión y Visión</h2>
            <a href="<?= BASE_URL ?>/app/admin/editar-descripcion.php" class="btn-editar">✎ Actualizar Descripción</a>
        </div>
        <div class="content-preview">
            <h3>Nuestra misión</h3>
            <p><?= htmlspecialchars($mision) ?></p>
            <h3>Nuestra visión</h3>
            <p><?= htmlspecialchars($vision) ?></p>
        </div>
    </section>

    <!-- SECCIÓN IMAGEN PRINCIPAL (EDITABLE) -->
    <section class="editable-section">
        <div class="section-header">
            <h2>Imagen Principal</h2>
            <a href="<?= BASE_URL ?>/app/admin/subir-foto.php" class="btn-editar">✎ Actualizar Imagen</a>
        </div>
        <div class="image-preview">
            <img src="<?= $imagen_actual ?>" alt="Imagen del home" style="max-width: 100%; max-height: 300px;">
        </div>
    </section>

    <!-- SECCIÓN REDES SOCIALES (EDITABLE) -->
    <section class="editable-section">
        <div class="section-header">
            <h2>Redes Sociales</h2>
            <a href="<?= BASE_URL ?>/app/admin/actualizar-redes.php" class="btn-editar">✎ Actualizar Redes</a>
        </div>
        <div class="social-preview">
            <p><strong>Instagram:</strong> @bohemius.tattoostudio</p>
            <p><strong>Facebook:</strong> Bohemius Tattoo Studio</p>
        </div>
    </section>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>