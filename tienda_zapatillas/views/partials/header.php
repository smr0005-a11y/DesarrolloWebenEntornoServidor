<?php
session_start();
?>

<link rel="stylesheet" href="/tienda_zapatillas/assets/css/style.css">

<header style="background:#007bff; padding:15px; color:white;">
    <div style="max-width:900px; margin:auto; display:flex; justify-content:space-between; align-items:center;">
        
        <strong>Tienda Zapatillas</strong>

        <nav>
            <a href="/tienda_zapatillas/index.php" style="color:white; margin-right:15px;">Inicio</a>
            <a href="/tienda_zapatillas/views/catalogo.php" style="color:white; margin-right:15px;">Catálogo</a>
            <a href="/tienda_zapatillas/views/carrito.php" style="color:white; margin-right:15px;">Carrito</a>

            <?php if(isset($_SESSION["usuario"])): ?>
                <?php if($_SESSION["usuario"]["rol"] === "admin"): ?>
                    <a href="/tienda_zapatillas/views/admin.php" style="color:white; margin-right:15px;">Panel Admin</a>
                <?php endif; ?>
                <a href="/tienda_zapatillas/controllers/logout.php" style="color:white;">Cerrar sesión</a>
            <?php else: ?>
                <a href="/tienda_zapatillas/views/login.php" style="color:white; margin-right:15px;">Iniciar sesión</a>
                <a href="/tienda_zapatillas/views/registro.php" style="color:white;">Registrarse</a>
            <?php endif; ?>
        </nav>

    </div>
</header>

<br><br>
