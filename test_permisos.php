<?php
$carpeta = 'C:/xampp/htdocs/Bohemius-Tatto-Studio/private/uploads/banners/';
if (is_writable($carpeta)) {
    echo "La carpeta tiene permisos de escritura.";
} else {
    echo "La carpeta NO tiene permisos de escritura.";
}
?>