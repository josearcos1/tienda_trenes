<?php
$host = "localhost"; 
$user = "root";      // Usuario por defecto en WAMP
$pass = "";          // ¡Contraseña debe estar VACÍA en WAMP!
$db = "tienda_trenes";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    echo "¡Conexión exitosa!"; // Línea para prueba
} catch(PDOException $e) {
    die("Error real: " . $e->getMessage()); // Mostrará el error exacto
}
?>