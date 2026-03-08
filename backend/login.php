<?php
require_once __DIR__ . '/conexion.php'; // Ajusta la ruta
session_start();

if (isset($_SESSION['usuario_id'])) {
    // redirigir según rol...
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Ingresa email y contraseña.";
    } else {
        $stmt = $conn->prepare("SELECT id, nombre, password, rol_id FROM usuarios WHERE email = ? AND activo = 1");
        if (!$stmt) {
            die("Error en prepare: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $nombre, $hashed, $rol_id);
            $stmt->fetch();
            var_dump($id, $nombre, $hashed, $rol_id); exit;
            // Verificar que $hashed no sea null y sea string
            if ($hashed !== null && is_string($hashed) && password_verify($password, $hashed)) {
                // Login correcto
                $_SESSION['usuario_id'] = $id;
                $_SESSION['nombre'] = $nombre;
                $_SESSION['rol_id'] = $rol_id;
                // redirigir según rol...
                exit;
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado o inactivo.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
...