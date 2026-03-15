<?php
// includes/footer.php
// Asegurar que tenemos acceso a la configuración y conexión
if (!defined('ROOT_PATH')) {
    // Si no está definido, intentamos obtener la raíz del proyecto
    $root = dirname(__DIR__); // asumiendo que includes está en la raíz
    require_once $root . '/config.php';
}
require_once ROOT_PATH . '/backend/conexion.php';

// Obtener redes sociales de la base de datos
$redes = [];
$stmt = $conn->prepare("SELECT instagram, facebook FROM info_estudio WHERE id = 1");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    $redes = $result->fetch_assoc();
    $stmt->close();
} else {
    // Si hay error, asignar valores vacíos para evitar warnings
    $redes = ['instagram' => '', 'facebook' => ''];
}
?>
    </main> <!-- Cierre del main -->

    <footer class="footer">
        <div class="footer-content">
            <p>&copy; <?= date('Y') ?> Bohemius Tattoo Studio. Todos los derechos reservados.</p>
            <div class="footer-social">
                <?php if (!empty($redes['instagram'])): ?>
                    <a href="<?= htmlspecialchars($redes['instagram']) ?>" target="_blank" rel="noopener">
                        <i class="fab fa-instagram"></i> <!-- Icono de Instagram -->
                    </a>
                <?php endif; ?>

                <?php if (!empty($redes['facebook'])): ?>
                    <a href="<?= htmlspecialchars($redes['facebook']) ?>" target="_blank" rel="noopener">
                        <i class="fab fa-facebook"></i> <!-- Icono de Facebook -->
                    </a>
                <?php endif; ?>

                <?php if (!empty($redes['whatsapp'])): ?>
                    <a href="<?= htmlspecialchars($redes['whatsapp']) ?>" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

    <!-- Scripts JS -->
    <script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>