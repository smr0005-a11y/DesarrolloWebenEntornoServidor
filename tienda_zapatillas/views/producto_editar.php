<?php include "partials/header.php"; ?>

<?php
// NO repetir session_start() porque ya está en header.php

// Solo admins
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != "admin") {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

// Comprobar si llega el ID
if (!isset($_GET["id"])) {
    echo "<div class='container'><p>ID de producto no especificado.</p></div>";
    exit;
}

$id = $_GET["id"];

// Obtener datos del producto
$stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    echo "<div class='container'><p>Producto no encontrado.</p></div>";
    exit;
}
?>

<div class="container" style="max-width: 500px;">

    <h2>Editar Producto</h2>

    <form action="../controllers/productosController.php" method="POST">

        <input type="hidden" name="id" value="<?= $producto['id'] ?>">

        <label>Nombre</label>
        <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>

        <label>Descripción</label>
        <textarea name="descripcion"><?= $producto['descripcion'] ?></textarea>

        <label>Precio</label>
        <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required>

        <label>Stock</label>
        <input type="number" name="stock" value="<?= $producto['stock'] ?>" required>

        <button type="submit" name="editar" class="btn">Guardar cambios</button>

    </form>

</div>
