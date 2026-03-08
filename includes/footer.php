<?php
// footer.php
// Asegurar que BASE_URL esté definida (si la usas en el footer)
if (!defined('BASE_URL')) {
    $base_url = 'https://localhost/Bohemius-Tatto-Studio'; // Ajusta a tu proyecto
} else {
    $base_url = BASE_URL;
}
?>
    </main> <!-- Cierra el <main class="container"> abierto en header.php -->

    <!-- Pie de página -->
    <footer class="footer">
        <div class="footer-content">
            <!-- Información de contacto y derechos -->
            <div class="footer-info">
                <p>&copy; <?= date('Y') ?> Bohemius Tattoo Studio. Todos los derechos reservados.</p>
                <p>
                    <a href="<?= $base_url ?>/public/avisoprivacidad.php">Aviso de Privacidad</a> | 
                    <a href="<?= $base_url ?>/public/terminos.php">Términos y Condiciones</a>
                </p>
            </div>

            <!-- Redes sociales -->
            <div class="footer-social">
                <a href="https://www.instagram.com/bohemius.tattoostudio/" target="_blank" rel="noopener">
                    <img src="<?= $base_url ?>/img/instagram-icon.png" alt="Instagram">
                </a>
                <a href="https://www.facebook.com/profile.php?id=100086259794438" target="_blank" rel="noopener">
                    <img src="<?= $base_url ?>/img/facebook-icon.png" alt="Facebook">
                </a>
                <!-- Agrega más redes si lo deseas -->
            </div>

                <!-- Información de contacto -->
                <div class="footer-contacto">   
                    <p><strong>Bohemius Tattoo Studio</strong></p>
                    <p>Fraccionamiento Reynosa, Calle 20 de Noviembre #514-C</p>
                    <p>Tel: +52 899 467 4499</p>
                </div>

            </div>
        </div>
    </footer>

    <!-- Scripts JavaScript (colocados al final para mejorar velocidad de carga) -->
    <script src="https://localhost/Bohemius-Tatto-Studio/js/main.js"></script>
    <script src="https://localhost/Bohemius-Tatto-Studio/js/init.js"></script>
    <!-- Otros scripts específicos pueden ir aquí -->

</body>     
</html>