<?php
session_start();
require 'includes/conexion.php';
require 'includes/funciones.php';

// Redirigir si ya está logueado
if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// Procesar formulario
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = limpiar_input($_POST['nombre'] ?? '');
    $email = limpiar_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validaciones
    if (strlen($nombre) < 3) {
        $errores['nombre'] = 'El nombre debe tener al menos 3 caracteres';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Email no válido';
    } elseif (emailExiste($conn, $email)) {
        $errores['email'] = 'Este email ya está registrado';
    }

    if (strlen($password) < 8) {
        $errores['password'] = 'La contraseña debe tener al menos 8 caracteres';
    } elseif ($password !== $confirm_password) {
        $errores['confirm_password'] = 'Las contraseñas no coinciden';
    }

    // Registrar si no hay errores
    if (empty($errores)) {
        if (registrarUsuario($conn, $nombre, $email, $password)) {
            $_SESSION['registro_exitoso'] = true;
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Tienda de Trenes</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .registro-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <div class="registro-container">
            <h2>Crear Cuenta</h2>
            
            <form method="POST" action="registro.php">
                <div class="form-group">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre ?? '') ?>" required>
                    <?php if (isset($errores['nombre'])): ?>
                        <span class="error-message"><?= $errores['nombre'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                    <?php if (isset($errores['email'])): ?>
                        <span class="error-message"><?= $errores['email'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                    <?php if (isset($errores['password'])): ?>
                        <span class="error-message"><?= $errores['password'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar Contraseña</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <?php if (isset($errores['confirm_password'])): ?>
                        <span class="error-message"><?= $errores['confirm_password'] ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Registrarse</button>
            </form>

            <p style="text-align: center; margin-top: 1rem;">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
            </p>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>