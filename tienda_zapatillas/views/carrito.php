<?php include "partials/header.php"; ?>

<?php
require_once "../config/db.php";

$carrito = $_SESSION["carrito"] ?? [];

if (empty($carrito)) {
    echo "<div class='container'>";
    echo "<h2>El carrito está vacío</h2>";
    echo "<a href='catalogo.php' class='btn'>Volver al catálogo</a>";
    echo "</div>";
    exit;
}

// Obtener productos del carrito
$ids = implode(",", array_keys($carrito));
$stmt = $conexion->query("SELECT * FROM productos WHERE id IN ($ids)");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">

    <h2 style="text-align:center; margin-bottom:30px;">Tu carrito</h2>

    <div class="cart-grid">

        <?php foreach ($productos as $p): ?>

            <?php
            // Imagen del producto o imagen por defecto
            $imagen = $p['imagen'] ?: 'default.png';
            ?>

            <div class="cart-item">

                <!-- Imagen del producto -->
                <img src="../assets/img/<?= $imagen ?>" class="cart-img">

                <div class="cart-info">
                    <h3><?= $p["nombre"] ?></h3>
                    <p><?= $p["descripcion"] ?></p>

                    <div class="cart-price">
                        <span><?= $p["precio"] ?> €</span>
                        <span>x <?= $carrito[$p["id"]] ?></span>
                    </div>

                    <p class="cart-total-item">
                        Total: <?= $p["precio"] * $carrito[$p["id"]] ?> €
                    </p>

                    <a class="btn btn-remove" href="../controllers/carritoController.php?remove=<?= $p["id"] ?>">
                        Eliminar
                    </a>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- Resumen del pedido -->
    <div class="cart-summary">
        <h3>Total del pedido: 
            <strong>
                <?php
                    $total = 0;
                    foreach ($productos as $p) {
                        $total += $p["precio"] * $carrito[$p["id"]];
                    }
                    echo $total . " €";
                ?>
            </strong>
        </h3>

        <a href="catalogo.php" class="btn">Seguir comprando</a>
        <a href="../controllers/pedidoController.php" class="btn btn-primary">Finalizar compra</a>
    </div>

</div>
