<?php
$carrito_count = isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0;
?>
<header>
    <nav>
        <a href="index.php" class="logo">Vía Libre 🚂</a>
        <div class="nav-links">
            <a href="productos.php">Catálogo</a>
            <a href="carrito.php">Carrito (<span id="contador-carrito"><?= $carrito_count ?></span>)</a>
        </div>
    </nav>
</header>