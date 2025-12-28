<?php include "partials/header.php"; ?>

<?php
// NO repetir session_start() porque ya está en header.php

// Solo admins
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != "admin") {
    header("Location: login.php");
    exit;
}
?>

<div class="container" style="max-width: 500px;">

    <h2>Añadir Producto</h2>

    <form action="../controllers/productosController.php" method="POST">

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Descripción</label>
        <textarea name="descripcion"></textarea>

        <label>Precio</label>
        <input type="number" step="0.01" name="precio" required>

        <label>Stock</label>
        <input type="number" name="stock" required>

        <button type="submit" name="crear" class="btn">Crear producto</button>

    </form>

</div>
