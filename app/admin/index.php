<?php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea admin (rol_id = 1)
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

include ROOT_PATH . '/includes/header.php';

// Obtener la información actual del estudio (solo una fila)
$stmt = $conn->prepare("SELECT mision, vision, banner_principal FROM info_estudio WHERE id = 1");
$stmt->execute();
$stmt->bind_result($mision, $vision, $banner);
$stmt->fetch();
$stmt->close();
?>

<div class="admin-home">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h1>
    <p class="admin-subtitle">Panel de administración de Bohemius Tattoo Studio</p>

    <!-- Tarjetas de acceso rápido -->
    <div class="quick-cards">
        <a href="servicios.php" class="card">
            <h3>Servicios</h3>
            <p>Gestiona tatuajes, perforaciones y promociones</p>
        </a>
        <a href="residentes.php" class="card">
            <h3>Residentes</h3>
            <p>Administra artistas y sus perfiles</p>
        </a>
        <a href="citas.php" class="card">
            <h3>Citas</h3>
            <p>Revisa y administra todas las citas</p>
        </a>
        <a href="calendario.php" class="card">
            <h3>Calendario</h3>
            <p>Vista general de la agenda</p>
        </a>
        <a href="cuidados.php" class="card">
            <h3>Cuidados</h3>
            <p>Edita instrucciones post-tatuaje/perforación</p>
        </a>
    </div>

    <!-- Sección de edición de Misión y Visión -->
    <div class="info-editor">
        <h2>Información del estudio</h2>
        
        <form action="editar_info.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="mision">Misión:</label>
                <textarea name="mision" id="mision" rows="4"><?= htmlspecialchars($mision) ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="vision">Visión:</label>
                <textarea name="vision" id="vision" rows="4"><?= htmlspecialchars($vision ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="imagen">Imagen principal (banner):</label>
                <input type="file" name="imagen" id="imagen" accept="image/*">
                <?php if ($banner): ?>
                    <p>Imagen actual: <img src="<?= BASE_URL . '/' . $banner ?>" width="200"></p>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn-guardar">Actualizar información</button>
        </form>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>