<?php
$carpeta = __DIR__ . '/private/uploads/servicios/';
if (!file_exists($carpeta)) {
    mkdir($carpeta, 0777, true); // Crear con permisos
    echo "Carpeta creada.<br>";
}
if (is_writable($carpeta)) {
    echo "La carpeta tiene permisos de escritura.";
} else {
    echo "La carpeta NO tiene permisos de escritura.";
}
?>