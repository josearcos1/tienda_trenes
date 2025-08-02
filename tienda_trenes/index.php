<?php
session_start();
require 'includes/conexion.php';
require 'includes/funciones.php';

$destacados = obtenerProductosDestacados($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Trenes Moderna</title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="hero">
            <h1>Colecciones Exclusivas de Trenes</h1>
            <a href="productos.php" class="btn">Ver Catálogo</a>
        </section>

        <section class="productos-destacados">
            <?php foreach ($destacados as $producto): ?>
                <div class="producto-card" data-id="<?= $producto['id'] ?>">
                    <img src="assets/img/<?= htmlspecialchars($producto['imagen'] ?? '') ?>" alt="<?= htmlspecialchars($producto['nombre'] ?? '') ?>">
                    <h3><?= htmlspecialchars($producto['nombre']) ?></h3>
                    <p class="precio">$<?= number_format($producto['precio'], 2) ?></p>
                    <button class="btn-add" onclick="añadirAlCarrito(<?= $producto['id'] ?>)">Añadir al Carrito</button>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

    <script src="assets/js/carrito.js"></script>
</body>
</html>