<?php
// /backend/signup.php
require_once __DIR__ . '/../config.php';   // Define BASE_URL y arranca sesión
require_once __DIR__ . '/conexion.php';    // Conexión a BD

$error = '';
$nombre = $email = $telefono = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar_password'] ?? '';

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
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $conn->prepare("INSERT INTO usuarios (rol_id, nombre, email, password, telefono) VALUES (3, ?, ?, ?, ?)");
            $stmt_insert->bind_param("ssss", $nombre, $email, $hashed, $telefono);
            if ($stmt_insert->execute()) {
                $_SESSION['registro_exitoso'] = "Cuenta creada. Ahora inicia sesión.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Error al crear la cuenta: " . $conn->error;
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Bohemius</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="<?= BASE_URL ?>/img/logocompleto.png" alt="Bohemius" class="login-logo">
                <h2>Crear cuenta</h2>
                <p>Regístrate para solicitar tu cita</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" class="login-form">
                <div class="form-group">
                    <label>Nombre completo</label>
                    <input type="text" name="nombre" value="<?= htmlspecialchars($nombre ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Teléfono (opcional)</label>
                    <input type="text" name="telefono" value="<?= htmlspecialchars($telefono ?? '') ?>">
                </div>
                <div style="position: relative;">
                    <label>Contraseña (mínimo 6 caracteres):</label>
                    <input type="password" name="password" id="password" required>
                    <i class="fas fa-eye" id="togglePassword" style="position: absolute; right: 10px; top: 70%; transform: translateY(-50%); cursor: pointer;"></i>
                </div>
                <div style="position: relative;">
                    <label>Confirmar contraseña:</label>
                    <input type="password" name="confirmar_password" id="confirmar_password" required>
                    <i class="fas fa-eye" id="toggleConfirm" style="position: absolute; right: 10px; top: 70%; transform: translateY(-50%); cursor: pointer;"></i>
                </div>  
              <button type="submit" class="btn-login">Registrarse</button>
            </form>

            <div class="login-footer">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
            </div>
        </div>
    </div>

    <script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const toggleConfirm = document.getElementById('toggleConfirm');
    const confirm = document.getElementById('confirmar_password');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
    });
    toggleConfirm.addEventListener('click', function() {
        const type = confirm.getAttribute('type') === 'password' ? 'text' : 'password';
        confirm.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
    });
    </script>

</body>
</html>