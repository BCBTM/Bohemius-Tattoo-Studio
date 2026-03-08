<?php
require_once 'http://localhost/Bohemius-Tatto-Studio/backend/conexion.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Ingresa email y contraseña.";
    } else {
        $stmt = $conn->prepare("SELECT id, nombre, password, rol_id FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $nombre, $hashed, $rol_id);
            $stmt->fetch();

            if ($hashed !== null && password_verify($password, $hashed)) {
                $_SESSION['usuario_id'] = $id;
                $_SESSION['nombre'] = $nombre;
                $_SESSION['rol_id'] = $rol_id;

                // Redirigir según rol
                switch ($rol_id) {
                    case 1: header("Location: http://localhost/Bohemius-Tatto-Studio/app/admin/"); break;
                    case 2: header("Location: http://localhost/Bohemius-Tatto-Studio/app/residente/"); break;
                    case 3: header("Location: http://localhost/Bohemius-Tatto-Studio/app/cliente/index.php"); break;
                    default: header("Location: http://localhost/Bohemius-Tatto-Studio/public/index.php");
                }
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
<html>
<head>
    <title>Login</title>
</head>
<body>
    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Contraseña" required><br>
        <button type="submit">Iniciar sesión</button>
    </form>
</body>
</html>