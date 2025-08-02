<?php
session_start();
require 'includes/conexion.php';
require 'includes/funciones.php';

// Procesar formulario si se envía
$mensaje_enviado = false;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $asunto = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    // Validaciones
    if (empty($nombre)) {
        $errores['nombre'] = 'Por favor ingresa tu nombre';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Por favor ingresa un email válido';
    }

    if (empty($mensaje)) {
        $errores['mensaje'] = 'Por favor escribe tu mensaje';
    }

    // Si no hay errores, procesar
    if (empty($errores)) {
        // Guardar en base de datos (ejemplo)
        $stmt = $conn->prepare("INSERT INTO contactos (nombre, email, asunto, mensaje) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $asunto, $mensaje]);
        
        $mensaje_enviado = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | Tienda de Trenes</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .contacto-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 40px auto;
        }
        
        .formulario-contacto {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        
        textarea {
            min-height: 150px;
        }
        
        .btn-enviar {
            background: var(--color-primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        
        .btn-enviar:hover {
            background: var(--color-primary-dark);
        }
        
        .info-contacto {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
        }
        
        .info-item {
            margin-bottom: 25px;
        }
        
        .info-item h3 {
            color: var(--color-primary);
            margin-bottom: 10px;
        }
        
        .mapa {
            height: 300px;
            width: 100%;
            border: none;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .contacto-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <h1 class="page-title">Contacta con Nosotros</h1>
        
        <?php if ($mensaje_enviado): ?>
            <div class="success-message">
                ¡Gracias por contactarnos! Hemos recibido tu mensaje y te responderemos pronto.
            </div>
        <?php endif; ?>
        
        <div class="contacto-container">
            <section class="formulario-contacto">
                <h2>Envíanos un Mensaje</h2>
                
                <form method="POST" action="contacto.php">
                    <div class="form-group">
                        <label for="nombre">Nombre Completo *</label>
                        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre ?? '') ?>" required>
                        <?php if (isset($errores['nombre'])): ?>
                            <span class="error-message"><?= $errores['nombre'] ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Correo Electrónico *</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                        <?php if (isset($errores['email'])): ?>
                            <span class="error-message"><?= $errores['email'] ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="asunto">Asunto</label>
                        <select id="asunto" name="asunto">
                            <option value="Consulta general">Consulta general</option>
                            <option value="Soporte técnico">Soporte técnico</option>
                            <option value="Información de productos">Información de productos</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" required><?= htmlspecialchars($mensaje ?? '') ?></textarea>
                        <?php if (isset($errores['mensaje'])): ?>
                            <span class="error-message"><?= $errores['mensaje'] ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn-enviar">Enviar Mensaje</button>
                </form>
            </section>
            
            <section class="info-contacto">
                <h2>Información de Contacto</h2>
                
                <div class="info-item">
                    <h3>Dirección</h3>
                    <p>C/Primavera, 33</p>
                    <p>18100 - Granada, España</p>
                </div>
                
                <div class="info-item">
                    <h3>Horario de Atención</h3>
                    <p>Lunes a Viernes: 9:00 - 14:00 / 16:00 - 20:00</p>
                    <p>Sábados: 10:00 - 14:00</p>
                </div>
                
                <div class="info-item">
                    <h3>Contacto Directo</h3>
                    <p>Teléfono: +34 666 666 666</p>
                    <p>Email: info@tiendatrenes.com</p>
                </div>
                
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3178.347316056346!2d-3.601584684770034!3d37.17737997987082!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd71fce62d32c27d%3A0x9258f79dd3600d72!2sC.%20Primavera%2C%2033%2C%2018100%20Las%20Gabias%2C%20Granada!5e0!3m2!1ses!2ses!4v1620000000000!5m2!1ses!2ses" 
                class="mapa" allowfullscreen="" loading="lazy"></iframe>
            </section>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>