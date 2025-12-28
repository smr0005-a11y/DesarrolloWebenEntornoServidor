<?php include "partials/header.php"; ?>

<?php
require_once "../config/db.php";

// Obtener productos
$stmt = $conexion->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">

    <h2 style="text-align:center; margin-bottom:30px;">Catálogo de productos</h2>

    <div style="text-align:center; margin-bottom:20px;">
        <a href="carrito.php" class="btn">Ver carrito</a>
        <a href="../index.php" class="btn">Volver al inicio</a>
    </div>

    <div class="product-grid">
        <?php foreach ($productos as $p): ?>
            <div class="product-card">

                <img src="../assets/img/<?= $p['imagen'] ?: 'default.png' ?>" class="product-img">


                <h3><?= $p["nombre"] ?></h3>
                <p><?= $p["descripcion"] ?></p>
                <p class="price"><?= $p["precio"] ?> €</p>

                <a class="btn" href="../controllers/carritoController.php?add=<?= $p["id"] ?>">
                    Añadir al carrito
                </a>
            </div>
        <?php endforeach; ?>
    </div>

</div>
