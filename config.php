<?php
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
ini_set('session.cookie_path', '/');
session_start();
// config.php
define('BASE_URL', 'http://localhost/Bohemius-Tatto-Studio');

// Detectar entorno
if ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_ADDR'] == '127.0.0.1') {
    define('ROOT_PATH', 'C:/xampp/htdocs/Bohemius-Tatto-Studio');
    define('UPLOAD_PATH', ROOT_PATH . '/private/uploads/');
} else {
    // Producción (Linux)
    define('ROOT_PATH', '/home/usuario/Bohemius-Tatto-Studio'); // Ajusta
    define('UPLOAD_PATH', '/home/usuario/private/uploads/');
}

define('UPLOAD_URL', BASE_URL . '/ver_imagen.php?file=');

// Configuración de email (Gmail)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'bohemiustattoostudio@gmail.com');       // El correo de Bohemius
define('SMTP_PASS', 'akjm dzsa gnwu vimy'); // Si tienes 2FA, usa contraseña de aplicación
define('SMTP_FROM', 'bohemiustattoostudio@gmail.com');
define('SMTP_FROM_NAME', 'Bohemius Tattoo Studio');
?>


