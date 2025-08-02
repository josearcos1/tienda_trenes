<?php
function obtenerProductosDestacados($conn) {
    $stmt = $conn->prepare("SELECT * FROM productos WHERE stock > 0 ORDER BY RAND() LIMIT 6");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function añadirAlCarrito($id, $conn) {
    if (!filter_var($id, FILTER_VALIDATE_INT)) {
        return ['error' => 'ID inválido'];
    }

    $stmt = $conn->prepare("SELECT stock FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $stock = $stmt->fetchColumn();

    if ($stock < 1) {
        return ['error' => 'Producto agotado'];
    }

    $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + 1;
    return ['cantidad' => array_sum($_SESSION['carrito'])];
}

function filtrarProductos($conn, $tipo = '', $escala = '') {
    $sql = "SELECT * FROM productos WHERE stock > 0";
    $params = [];
    
    if ($tipo) {
        $sql .= " AND tipo = ?";
        $params[] = $tipo;
    }
    
    if ($escala) {
        $sql .= " AND escala = ?";
        $params[] = $escala;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function autenticarUsuario($conn, $email, $password) {
    $stmt = $conn->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario['password'])) {
        return $usuario;
    }
    return false;
}

// Registrar nuevo usuario
function registrarUsuario($conn, $nombre, $email, $password) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
    return $stmt->execute([$nombre, $email, $hashed_password]);
}

// Verificar si email existe
function emailExiste($conn, $email) {
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->rowCount() > 0;
}

// Limpiar inputs
function limpiar_input($data) {
    return htmlspecialchars(trim($data));
}

?>