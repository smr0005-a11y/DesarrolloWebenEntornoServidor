<?php include "partials/header.php"; ?>

<?php
// NO repetir session_start() porque ya está en header.php

// Si no hay sesión o no es admin, fuera
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != "admin") {
    header("Location: login.php");
    exit;
}
?>

<div class="container">

    <h2>Panel de Administración</h2>

    <p>Bienvenido, <strong><?php echo $_SESSION["usuario"]["nombre"]; ?></strong></p>

    <div style="margin-top: 20px;">
        <a href="productos.php" class="btn">Gestionar productos</a>
        <a href="usuarios.php" class="btn">Gestionar usuarios</a>
        <a href="../controllers/logout.php" class="btn">Cerrar sesión</a>
    </div>

    <hr style="margin: 30px 0;">

    <!-- Dashboard opcional -->
    <h3>Resumen rápido</h3>

    <div class="stats">
        <div class="stat-box">
            <h3>
                <?php
                require_once "../config/db.php";
                $totalProductos = $conexion->query("SELECT COUNT(*) FROM productos")->fetchColumn();
                echo $totalProductos;
                ?>
            </h3>
            <p>Productos</p>
        </div>

        <div class="stat-box">
            <h3>
                <?php
                $totalUsuarios = $conexion->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
                echo $totalUsuarios;
                ?>
            </h3>
            <p>Usuarios</p>
        </div>

        <div class="stat-box">
            <h3>
                <?php
                $totalPedidos = $conexion->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
                echo $totalPedidos;
                ?>
            </h3>
            <p>Pedidos</p>
        </div>
    </div>

</div>
