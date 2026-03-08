<?php
require 'conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar_password'];

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($password) || empty($confirmar)) {
        $error = "Todos los campos son obligatorios.";
    } elseif ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden.";
    } elseif (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar si el email ya existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "El correo electrónico ya está registrado.";
        } else {
            // Insertar nuevo cliente (rol_id = 3)
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (rol_id, nombre, email, password, telefono) VALUES (3, ?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nombre, $email, $hashed, $telefono);
            if ($stmt->execute()) {
                $_SESSION['registro_exitoso'] = "Cuenta creada. Ahora inicia sesión.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Error al crear la cuenta: " . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registro - Bohemius</title>
</head>
<body>
    <h2>Crear cuenta</h2>
    <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="post" action="">
        <label>Nombre completo:</label><br>
        <input type="text" name="nombre" required><br>
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        <label>Teléfono (opcional):</label><br>
        <input type="text" name="telefono"><br>
        <label>Contraseña (mínimo 6 caracteres):</label><br>
        <input type="password" name="password" required><br>
        <label>Confirmar contraseña:</label><br>
        <input type="password" name="confirmar_password" required><br>
        <button type="submit">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</body>
</html>