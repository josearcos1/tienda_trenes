// Carrito con validación de stock
async function añadirAlCarrito(idProducto) {
    try {
        const response = await fetch(`includes/funciones.php?accion=añadir&id=${idProducto}`);
        const data = await response.json();
        
        if (data.error) {
            alert(data.error);
        } else {
            actualizarContadorCarrito(data.cantidad);
            mostrarNotificacion('Producto añadido al carrito');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function actualizarContadorCarrito(cantidad) {
    const contador = document.getElementById('contador-carrito');
    if (contador) contador.textContent = cantidad;
}

function mostrarNotificacion(mensaje) {
    // Implementa notificaciones toast
}