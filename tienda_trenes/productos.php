<?php
require 'includes/conexion.php';
require 'includes/funciones.php';

$tipo = $_GET['tipo'] ?? '';
$escala = $_GET['escala'] ?? '';

$productos = filtrarProductos($conn, $tipo, $escala);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo Completo | Tienda de Trenes</title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <!-- Filtros -->
        <section class="filtros">
            <form id="form-filtros">
                <select name="tipo" id="filtro-tipo">
                    <option value="">Todos los tipos</option>
                    <option value="eléctrico">Eléctricos</option>
                    <option value="vapor">Vapor</option>
                </select>

                <select name="escala" id="filtro-escala">
                    <option value="">Todas las escalas</option>
                    <option value="HO">HO (1:87)</option>
                    <option value="N">N (1:160)</option>
                </select>

                <button type="submit">Filtrar</button>
            </form>
        </section>

        <!-- Listado de Productos -->
        <section class="grid-productos">
            <?php foreach ($productos as $producto): ?>
                <div class="producto" 
                     data-id="<?= $producto['id'] ?>" 
                     data-tipo="<?= $producto['tipo'] ?>" 
                     data-escala="<?= $producto['escala'] ?>">
                    <img src="assets/img/<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>">
                    <h3><?= $producto['nombre'] ?></h3>
                    <p class="precio">$<?= number_format($producto['precio'], 2) ?></p>
                    <button class="btn-add">Añadir al Carrito</button>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

    <script src="assets/js/filters.js"></script>
    <script src="assets/js/carrito.js"></script>
</body>
</html>