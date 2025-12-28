<?php include "partials/header.php"; ?>

<?php
// Solo admins
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != "admin") {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

// Obtener todos los productos
$stmt = $conexion->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">

    <h2>Gestión de Productos</h2>

    <div style="margin-bottom: 20px;">
        <a href="admin.php" class="btn">Volver al panel</a>
        <a href="producto_nuevo.php" class="btn">Añadir producto</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p["id"] ?></td>
                <td><?= $p["nombre"] ?></td>
                <td><?= $p["precio"] ?> €</td>
                <td><?= $p["stock"] ?></td>
                <td>
                    <a class="btn" href="producto_editar.php?id=<?= $p["id"] ?>">Editar</a>
                    <a class="btn" href="../controllers/productosController.php?eliminar=<?= $p["id"] ?>">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>
