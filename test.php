<?php
$ruta = __DIR__ . '/backend/logout.php';
echo "Ruta absoluta: " . $ruta . "<br>";
if (file_exists($ruta)) {
    echo "✅ El archivo EXISTE.";
} else {
    echo "❌ El archivo NO EXISTE.";
}
?>