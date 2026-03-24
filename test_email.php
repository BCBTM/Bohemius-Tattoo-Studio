<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/backend/email_helper.php';

$email = 'modoincognitojajajj@gmail.com'; // Pon aquí un correo al que tengas acceso
$asunto = 'Prueba de correo desde Bohemius';
$cuerpo = '<h1>Prueba exitosa</h1><p>Este es un correo de prueba enviado desde el sistema de Bohemius Tattoo Studio.</p>';

if (send_email($email, $asunto, $cuerpo)) {
    echo "Correo enviado correctamente a $email";
} else {
    echo "Error al enviar el correo.";
}
?>