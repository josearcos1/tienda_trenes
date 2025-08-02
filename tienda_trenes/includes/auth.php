<?php
session_start();

function verificarAutenticacion() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
    // Verificar rol de administrador
function verificarRolAdmin() {
    if ($_SESSION['usuario_rol'] !== 'admin') {
        header('Location: ../index.php');
        exit;
    }
}

// Obtener estadísticas (para dashboard)
function obtenerTotalProductos($conn) {
    $stmt = $conn->query("SELECT COUNT(*) FROM productos");
    return $stmt->fetchColumn();
}

function obtenerPedidosRecientes($conn) {
    $stmt = $conn->query("SELECT p.id, u.nombre as nombre_usuario, p.total, p.fecha 
                         FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id 
                         ORDER BY p.fecha DESC LIMIT 5");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}