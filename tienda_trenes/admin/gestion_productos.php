<?php
require '../includes/auth.php';
verificarAutenticacion();
verificarRolAdmin();

// Acciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'crear':
                crearProducto($conn, $_POST);
                break;
            case 'editar':
                actualizarProducto($conn, $_POST);
                break;
            case 'eliminar':
                eliminarProducto($conn, $_POST['id']);
                break;
        }
    }
}

$productos = obtenerTodosProductos($conn);
?>
<!-- Interfaz CRUD completa con tabla editable y formulario modal -->