<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config.php';
}
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="<?= BASE_URL ?>/index.php">Bohemius</a>
        </div>
        <ul class="nav-menu">
            <li><a href="<?= BASE_URL ?>/index.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Servicios ▼</a>
                <ul class="dropdown-menu">
                    <li><a href="<?= BASE_URL ?>/public/servicios/tatuajes.php">Tatuajes</a></li>
                    <li><a href="<?= BASE_URL ?>/public/servicios/perforaciones.php">Perforaciones</a></li>
                    <li><a href="<?= BASE_URL ?>/public/servicios/promociones.php">Promociones</a></li>
                </ul>
            </li>
            <li><a href="<?= BASE_URL ?>/public/residentes.php">Residentes</a></li>
            <li><a href="<?= BASE_URL ?>/public/galeria.php">Galería</a></li>
            <li><a href="<?= BASE_URL ?>/public/ubicacion.php">Ubicación</a></li>
            <li><a href="<?= BASE_URL ?>/public/citas/citas.php">Citas</a></li>
            <li><a href="<?= BASE_URL ?>/public/cuidados.php">Cuidados</a></li>
        </ul>
    </div>
</nav>