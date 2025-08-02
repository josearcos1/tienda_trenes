<?php
require 'includes/conexion.php';
require 'includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar compra
    procesarCompra($conn);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Carrito | Tienda de Trenes</title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <h1>Tu Carrito de Compra</h1>
        
        <div id="lista-carrito">
            <?php if (empty($_SESSION['carrito'])): ?>
                <p>Tu carrito está vacío</p>
            <?php else: ?>
                <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>
                    <?php $producto = obtenerProducto($conn, $id); ?>
                    <div class="item-carrito">
                        <span><?= $producto['nombre'] ?></span>
                        <span>Cantidad: <?= $cantidad ?></span>
                        <span>Total: $<?= number_format($producto['precio'] * $cantidad, 2) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <form action="carrito.php" method="POST">
            <button type="submit">Finalizar Compra</button>
        </form>
    </main>
</body>
</html>