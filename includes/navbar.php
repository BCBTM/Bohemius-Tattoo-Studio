<?php
// Asegurarnos de tener la sesión iniciada para acceder a $_SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no está definida BASE_URL, la definimos (por si este archivo se incluye sin config.php)
if (!defined('BASE_URL')) {
    // Intentamos calcularla basándonos en la estructura de carpetas
    $base = 'http://localhost/Bohemius-Tatto-Studio'; // Cámbialo si tu proyecto tiene otro nombre
    define('BASE_URL', $base);
}

// Variables útiles
$logueado = isset($_SESSION['usuario_id']);
$rol_id = $_SESSION['rol_id'] ?? null;
$nombre = $_SESSION['nombre'] ?? 'Usuario';
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="<?= BASE_URL ?>/app/cliente/index.php">Bohemius</a>
        </div>
        <ul class="nav-menu">
            <!-- Menú público siempre visible -->
            <li><a href="<?= BASE_URL ?>/app/cliente/index.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Servicios ▼</a>
                <ul class="dropdown-menu">
                    <li><a href="<?= BASE_URL ?>/app/cliente/servicios/tatuajes.php">Tatuajes</a></li>
                    <li><a href="<?= BASE_URL ?>/app/cliente/servicios/perforaciones.php">Perforaciones</a></li>
                    <li><a href="<?= BASE_URL ?>/app/cliente/servicios/promociones.php">Promociones</a></li>
                </ul>
            </li>
            <li><a href="<?= BASE_URL ?>/app/cliente/residentes.php">Residentes</a></li>
            <li><a href="<?= BASE_URL ?>/app/cliente/galeria.php">Galería</a></li>
            <li><a href="<?= BASE_URL ?>/app/cliente/ubicacion.php">Ubicación</a></li>
            <li><a href="<?= BASE_URL ?>/app/cliente/citas/citas.php">Citas</a></li>
            <li><a href="<?= BASE_URL ?>/app/cliente/cuidados.php">Cuidados</a></li>

            <!-- Opciones según estado de sesión -->
            <?php if ($logueado): ?>
                <!-- Usuario logueado: menú desplegable con su nombre -->
                <li class="dropdown">
                    <a href="#"><?= htmlspecialchars($nombre) ?> ▼</a>
                    <ul class="dropdown-menu">
                        <?php if ($rol_id == 1): ?>
                            <li><a href="<?= BASE_URL ?>/app/admin/">Panel Admin</a></li>
                        <?php elseif ($rol_id == 2): ?>
                            <li><a href="<?= BASE_URL ?>/app/residente/">Panel Residente</a></li>
                        <?php elseif ($rol_id == 3): ?>
                            <li><a href="<?= BASE_URL ?>/app/cliente/">Mis Citas</a></li>
                            <li><a href="<?= BASE_URL ?>/app/cliente/solicitar.php">Nueva Cita</a></li>
                        <?php endif; ?>
                        <li><a href="http://localhost/Bohemius-Tatto-Studio/backend/logout.php">Cerrar sesión</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <!-- Visitante: enlaces directos a login/registro -->
                <li><a href="<?= BASE_URL ?>/backend/login.php">Iniciar sesión</a></li>
                <li><a href="<?= BASE_URL ?>/backend/signup.php">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>