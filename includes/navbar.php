<?php
// navbar.php
// Asegurar sesión iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definir BASE_URL si no está definida (para usarla en los enlaces)
if (!defined('BASE_URL')) {
    // Ajusta esta constante al nombre de tu carpeta raíz
    define('BASE_URL', '/Bohemius-Tatto-Studio');
}

// Obtener rol del usuario logueado (si existe)
$rol_id = $_SESSION['rol_id'] ?? null;
$logueado = isset($_SESSION['usuario_id']);
?>
<nav class="navbar">
    <div class="nav-container">
        <!-- Botón para menú hamburguesa en móviles (opcional) -->
        <button class="nav-toggle" aria-label="Abrir menú">☰</button>
        
        <!-- Menú principal -->
        <ul class="nav-menu">
            <li><a href="<?= BASE_URL ?>/index.php">Home</a></li>
            
            <!-- Dropdown Servicios -->
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">Servicios ▼</a>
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
            
            <?php if ($logueado): ?>
                <!-- Usuario logueado: muestra dropdown con opciones según rol -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Mi cuenta ▼</a>
                    <ul class="dropdown-menu">
                        <?php if ($rol_id == 1): // Admin ?>
                            <li><a href="<?= BASE_URL ?>/app/admin/">Panel de Administración</a></li>
                        <?php elseif ($rol_id == 2): // Residente ?>
                            <li><a href="<?= BASE_URL ?>/app/residente/">Mi Panel</a></li>
                            <li><a href="<?= BASE_URL ?>/app/residente/subir-trabajo.php">Subir trabajo</a></li>
                        <?php elseif ($rol_id == 3): // Cliente ?>
                            <li><a href="<?= BASE_URL ?>/app/cliente/mis-citas.php">Mis citas</a></li>
                            <li><a href="<?= BASE_URL ?>/app/cliente/solicitar-cita.php">Nueva cita</a></li>
                        <?php endif; ?>
                        <li><a href="<?= BASE_URL ?>/backend/logout.php">Cerrar sesión</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <!-- Usuario no logueado: enlaces a login/registro -->
                <li><a href="<?= BASE_URL ?>/backend/login.php">Iniciar sesión</a></li>
                <li><a href="<?= BASE_URL ?>/backend/signup.php">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- Script para el menú desplegable y toggle móvil (opcional, puedes ponerlo en main.js) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle para móviles
    const toggle = document.querySelector('.nav-toggle');
    const menu = document.querySelector('.nav-menu');
    if (toggle) {
        toggle.addEventListener('click', function() {
            menu.classList.toggle('active');
        });
    }

    // Dropdowns: mostrar al hacer clic (para móviles) o hover (para desktop con CSS)
    // Puedes manejarlo con CSS o con JS. Por simplicidad, aquí no se agrega funcionalidad extra,
    // asumimos que el CSS maneja :hover en desktop.
});
</script>