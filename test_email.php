<?php
require_once 'config.php';
require_once 'backend/email_helper.php';

$to = 'modoincognitojajajj@gmail.com'; // pon tu correo personal para probar
$subject = 'Prueba de correo desde Bohemius';
$body = '<h1>Hola!</h1><p>Este es un correo de prueba desde tu sistema.</p>';
if (send_email($to, $subject, $body)) {
    echo "Correo enviado correctamente.";
} else {
    echo "Error al enviar correo. Revisa la configuración SMTP y los logs.";
}
?>