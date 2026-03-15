<?php
// navbar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($base_url)) {
    require_once __DIR__ . '/../config.php';
}

$logueado = isset($_SESSION['usuario_id']);
$rol_id = $_SESSION['rol_id'] ?? null;
$nombre = $_SESSION['nombre'] ?? 'Usuario';
?>
<nav class="navbar">
    <div class="nav-container">
        <ul class="nav-menu">
            <!-- Elementos comunes a todos (públicos) -->
            <li><a href="<?= BASE_URL ?>/index.php">Home</a></li>

            <?php if ($rol_id == 1): ?>
                <!-- ADMIN: elementos específicos -->
                <li><a href="<?= BASE_URL ?>/app/admin/servicios.php">Servicios</a></li>
                <li><a href="<?= BASE_URL ?>/app/admin/residentes.php">Residentes</a></li>
                <li><a href="<?= BASE_URL ?>/app/admin/cuidados.php">Cuidados</a></li>
                <li><a href="<?= BASE_URL ?>/app/admin/citas.php">Citas</a></li>
                <li><a href="<?= BASE_URL ?>/app/admin/calendario.php">Calendario</a></li>
            <?php elseif ($rol_id == 2): ?>
                <!-- RESIDENTE: elementos específicos -->
                <li><a href="<?= BASE_URL ?>/app/residente/perfil.php">Perfil</a></li>
                <li><a href="<?= BASE_URL ?>/app/residente/galeria.php">Galería</a></li>
                <li><a href="<?= BASE_URL ?>/app/residente/citas.php">Citas</a></li>
                <li><a href="<?= BASE_URL ?>/app/residente/calendario.php">Calendario</a></li>
            <?php elseif ($rol_id == 3): ?>
                <!-- CLIENTE: elementos específicos (además de los públicos) -->
                <li><a href="<?= BASE_URL ?>/app/cliente/residentes.php">Residentes</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/galeria.php">Galería</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/ubicacion.php">Ubicación</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/cuidados.php">Cuidados</a></li>
                <!-- Dropdown de Servicios (tatuajes, perforaciones, promociones) -->
                <li class="dropdown">
                    <a href="#">Servicios ▼</a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= BASE_URL ?>/app/cliente/servicios/tatuajes.php">Tatuajes</a></li>
                        <li><a href="<?= BASE_URL ?>/app/cliente/servicios/perforaciones.php">Perforaciones</a></li>
                        <li><a href="<?= BASE_URL ?>/app/cliente/servicios/promociones.php">Promociones</a></li>
                    </ul>
                </li>
                <li><a href="<?= BASE_URL ?>/app/cliente/citas/citas.php">Citas</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/mis_citas.php">Mis Citas</a></li>
            <?php else: ?>
                <!-- VISITANTE (no logueado): solo elementos públicos -->
                <li><a href="<?= BASE_URL ?>/app/cliente/residentes.php">Residentes</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/galeria.php">Galería</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/ubicacion.php">Ubicación</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/cuidados.php">Cuidados</a></li>
                <li class="dropdown">
                    <a href="#">Servicios ▼</a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= BASE_URL ?>/app/cliente/servicios/tatuajes.php">Tatuajes</a></li>
                        <li><a href="<?= BASE_URL ?>/app/cliente/servicios/perforaciones.php">Perforaciones</a></li>
                        <li><a href="<?= BASE_URL ?>/app/cliente/servicios/promociones.php">Promociones</a></li>
                    </ul>
                </li>
                <li><a href="<?= BASE_URL ?>/app/cliente/citas/citas.php">Citas</a></li>
            <?php endif; ?>

            <!-- Menú de usuario (derecha) -->
            <?php if ($logueado): ?>
                <li class="dropdown">
                    <a href="#"><?= htmlspecialchars($nombre) ?> ▼</a>
                    <ul class="dropdown-menu">
                        <?php if ($rol_id == 1): ?>
                            <!-- Admin no tiene opciones extra aquí, ya tiene todo arriba -->
                        <?php elseif ($rol_id == 2): ?>
                            <!-- Residente ya tiene sus opciones arriba -->
                        <?php elseif ($rol_id == 3): ?>
                            <li><a href="<?= BASE_URL ?>/app/cliente/mis_citas.php">Mis Citas</a></li>
                            <li><a href="<?= BASE_URL ?>/app/cliente/citas/citas.php">Nueva Cita</a></li>
                        <?php endif; ?>
                        <li><a href="<?= BASE_URL ?>/backend/logout.php">Cerrar sesión</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="<?= BASE_URL ?>/backend/login.php">Iniciar sesión</a></li>
                <li><a href="<?= BASE_URL ?>/backend/signup.php">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>