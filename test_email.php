<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/backend/email_helper.php';

// Enviar un correo de prueba a tu propio email
$destino = "modoincognitojajajj@gmail.com"; // cámbialo por un correo donde puedas recibir
$asunto = "Prueba de correo desde Bohemius";
$cuerpo = "<p>Este es un correo de prueba para verificar la configuración SMTP.</p>";

// Intentar enviar y capturar errores
if (send_email($destino, $asunto, $cuerpo)) {
    echo "✅ Correo enviado correctamente.";
} else {
    echo "❌ Error al enviar el correo. Revisa el log de errores.";
}
?>