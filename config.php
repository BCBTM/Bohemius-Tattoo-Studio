<?php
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
define('SMTP_USER', 'tu_correo@gmail.com');       // Reemplaza con el correo de Bohemius
define('SMTP_PASS', 'tu_contraseña_o_app_password'); // Si tienes 2FA, usa contraseña de aplicación
define('SMTP_FROM', 'tu_correo@gmail.com');
define('SMTP_FROM_NAME', 'Bohemius Tattoo Studio');
?>

