<?php
session_start();
require_once "../config/db.php";

// Si el carrito está vacío, no se puede comprar
if (!isset($_SESSION["carrito"]) || empty($_SESSION["carrito"])) {
    echo "El carrito está vacío.";
    exit;
}

// Si no hay usuario logueado, obligamos a iniciar sesión
if (!isset($_SESSION["usuario"])) {
    echo "Debes iniciar sesión para completar la compra.";
    echo "<br><a href='../views/login.php'>Iniciar sesión</a>";
    exit;
}

$id_usuario = $_SESSION["usuario"]["id"];
$carrito = $_SESSION["carrito"];

// Calcular total
$total = 0;

foreach ($carrito as $id_producto => $cantidad) {
    $stmt = $conexion->prepare("SELECT precio FROM productos WHERE id = ?");
    $stmt->execute([$id_producto]);
    $precio = $stmt->fetchColumn();
    $total += $precio * $cantidad;
}

// Crear pedido
$stmt = $conexion->prepare("INSERT INTO pedidos (id_usuario, total) VALUES (?, ?)");
$stmt->execute([$id_usuario, $total]);

$id_pedido = $conexion->lastInsertId();

// Crear líneas de pedido
foreach ($carrito as $id_producto => $cantidad) {
    $stmt = $conexion->prepare("SELECT precio FROM productos WHERE id = ?");
    $stmt->execute([$id_producto]);
    $precio = $stmt->fetchColumn();

    $stmt = $conexion->prepare("INSERT INTO lineas_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_pedido, $id_producto, $cantidad, $precio]);
}

// Vaciar carrito
unset($_SESSION["carrito"]);

echo "<h2>Compra realizada con éxito</h2>";
echo "<p>Tu número de pedido es: $id_pedido</p>";
echo "<a href='../views/catalogo.php'>Volver al catálogo</a>";
