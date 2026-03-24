<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/backend/email_helper.php';

$destino = "tu_correo@gmail.com"; // Cámbialo por tu correo
$asunto = "Prueba";
$cuerpo = "Hola, esto es una prueba.";

if (send_email($destino, $asunto, $cuerpo)) {
    echo "✅ Enviado";
} else {
    echo "❌ Error (ver arriba)";
}