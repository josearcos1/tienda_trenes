<?php
require '../includes/auth.php';
verificarAutenticacion();
verificarRolAdmin();

// Obtener estadísticas
$stats = [
    'total_productos' => obtenerTotalProductos($conn),
    'total_usuarios' => obtenerTotalUsuarios($conn),
    'pedidos_recientes' => obtenerPedidosRecientes($conn)
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include '../includes/admin_header.php'; ?>

    <div class="admin-container">
        <aside class="admin-sidebar">
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="gestion_productos.php">Productos</a></li>
                    <li><a href="gestion_usuarios.php">Usuarios</a></li>
                    <li><a href="gestion_pedidos.php">Pedidos</a></li>
                </ul>
            </nav>
        </aside>

        <main class="admin-content">
            <h1>Dashboard</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Productos</h3>
                    <p><?= $stats['total_productos'] ?></p>
                </div>
                
                <div class="stat-card">
                    <h3>Usuarios</h3>
                    <p><?= $stats['total_usuarios'] ?></p>
                </div>
                
                <div class="stat-card">
                    <h3>Pedidos Hoy</h3>
                    <p><?= count($stats['pedidos_recientes']) ?></p>
                </div>
            </div>

            <section class="recent-orders">
                <h2>Pedidos Recientes</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['pedidos_recientes'] as $pedido): ?>
                        <tr>
                            <td><?= $pedido['id'] ?></td>
                            <td><?= $pedido['nombre_usuario'] ?></td>
                            <td>$<?= number_format($pedido['total'], 2) ?></td>
                            <td><?= $pedido['fecha'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <?php include '../includes/admin_footer.php'; ?>
</body>
</html>