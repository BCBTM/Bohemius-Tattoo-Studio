<?php
// includes/navbar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_log("Navbar - Usuario ID: " . ($_SESSION['usuario_id'] ?? 'null'));

if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config.php';
}

if (!isset($conn)) {
    require_once __DIR__ . '/../backend/conexion.php';
}

$logueado = isset($_SESSION['usuario_id']);
$rol_id = $_SESSION['rol_id'] ?? null;
$nombre = $_SESSION['nombre'] ?? 'Usuario';

// Obtener notificaciones no leídas del usuario (si está logueado)
$notificaciones = [];
$notificaciones_no_leidas = 0;
if ($logueado) {
    $stmt = $conn->prepare("SELECT * FROM notificaciones WHERE usuario_id = ? AND leido = 0 ORDER BY fecha DESC LIMIT 10");
    $stmt->bind_param("i", $_SESSION['usuario_id']);
    $stmt->execute();
    $notificaciones = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $notificaciones_no_leidas = count($notificaciones);
    $stmt->close();
}
?>
<nav class="navbar">
    <div class="nav-container">
        <ul class="nav-menu">
            <?php if ($rol_id == 1): // ADMIN ?>
                <!-- Menú para ADMIN -->
                <li><a href="<?= BASE_URL ?>/app/admin/index.php">Home</a></li>
                <li class="dropdown">
                    <a href="#">Servicios ▼</a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= BASE_URL ?>/app/admin/servicios/tatuajes.php">Tatuajes</a></li>
                        <li><a href="<?= BASE_URL ?>/app/admin/servicios/perforaciones.php">Perforaciones</a></li>
                        <li><a href="<?= BASE_URL ?>/app/admin/servicios/promociones.php">Promociones</a></li>
                    </ul>
                </li>
                <li><a href="<?= BASE_URL ?>/app/admin/residentes/index.php">Residentes</a></li>
                <li><a href="<?= BASE_URL ?>/app/admin/cuidados.php">Cuidados</a></li>
                <li><a href="<?= BASE_URL ?>/app/admin/calendario.php">Calendario de Citas</a></li>
                
            <?php elseif ($rol_id == 2): // RESIDENTE ?>
                <!-- Menú para RESIDENTE -->
                <li><a href="<?= BASE_URL ?>/app/residente/index.php">Perfil</a></li>
                <li><a href="<?= BASE_URL ?>/app/residente/trabajos.php">Galería</a></li>
                <li><a href="<?= BASE_URL ?>/app/residente/citas.php">Citas</a></li>
                <li><a href="<?= BASE_URL ?>/app/residente/calendario.php">Calendario</a></li>
                
            <?php elseif ($rol_id == 3): // CLIENTE ?>
                <!-- Menú para CLIENTE (logueado) -->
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
                <li><a href="<?= BASE_URL ?>/app/cliente/cuidados.php">Cuidados</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/nueva_cita.php">Solicitar Cita</a></li>
                <li><a href="<?= BASE_URL ?>/app/cliente/mis_citas.php">Mis Citas</a></li>
                
            <?php else: // VISITANTE (no logueado) ?>
                <!-- Menú PÚBLICO (visitantes) -->
                <li><a href="<?= BASE_URL ?>/index.php">Home</a></li>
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
                <li><a href="<?= BASE_URL ?>/app/cliente/cuidados.php">Cuidados</a></li>
            <?php endif; ?>

            <!-- Menú de usuario (siempre al final) -->
            <?php if ($logueado): ?>
                <li class="dropdown">
                    <a href="#"><?= htmlspecialchars($nombre) ?> ▼</a>
                    <ul class="dropdown-menu">
                        <?php if ($rol_id == 1): ?>
                            <li><a href="<?= BASE_URL ?>/app/admin/perfil.php">Mi Perfil</a></li>
                        <?php elseif ($rol_id == 2): ?>
                        <?php elseif ($rol_id == 3): ?>
                            <li><a href="<?= BASE_URL ?>/app/cliente/perfil.php">Mi Perfil</a></li>  
                        <?php endif; ?>
                        <li><a href="<?= BASE_URL ?>/backend/logout.php">Cerrar sesión</a></li>
                    </ul>
                </li>
                <!-- Notificaciones -->
                <li class="dropdown notificaciones">
                    <a href="#">
                        🔔 <?php if ($notificaciones_no_leidas > 0): ?>
                            <span class="badge"><?= $notificaciones_no_leidas ?></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (empty($notificaciones)): ?>
                            <li>No hay notificaciones</li>
                        <?php else: ?>
                            <?php foreach ($notificaciones as $n): ?>
                                <li>
                                    <a href="<?= htmlspecialchars($n['enlace']) ?>" onclick="marcarLeida(<?= $n['id'] ?>)">
                                        <?= htmlspecialchars($n['mensaje']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="<?= BASE_URL ?>/backend/login.php">Iniciar sesión</a></li>
                <li><a href="<?= BASE_URL ?>/backend/signup.php">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </div>
    <script>
    function marcarLeida(id) {
        fetch('<?= BASE_URL ?>/backend/marcar_notificacion.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + id
        });
    }
    </script>
</nav>