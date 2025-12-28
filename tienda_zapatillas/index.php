<?php include "views/partials/header.php"; ?>

<?php
require_once "config/db.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Zapatillas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- HERO PROFESIONAL -->
<div class="hero-pro">
    <div class="hero-content">
        <h1>Tu tienda de zapatillas favorita</h1>
        <p>Modelos exclusivos, precios competitivos y envío rápido a toda España.</p>

        <div class="hero-buttons">
            <a href="views/catalogo.php" class="btn btn-lg">Explorar catálogo</a>
            <a href="views/login.php" class="btn btn-sec btn-lg">Iniciar sesión</a>
        </div>
    </div>
</div>


<!-- SECCIÓN DE VENTAJAS -->
<div class="container">

    <h2 class="section-title">¿Por qué elegirnos?</h2>

    <div class="features-pro">
        <div class="feature-box-pro">
            <div class="icon">🚚</div>
            <h3>Envío 24/48h</h3>
            <p>Recibe tus zapatillas en tiempo récord.</p>
        </div>

        <div class="feature-box-pro">
            <div class="icon">🔒</div>
            <h3>Pago seguro</h3>
            <p>Protección total en cada compra.</p>
        </div>

        <div class="feature-box-pro">
            <div class="icon">🏆</div>
            <h3>Marcas top</h3>
            <p>Solo productos de calidad garantizada.</p>
        </div>
    </div>

    <!-- SECCIÓN DE CATEGORÍAS -->
    <h2 class="section-title" style="margin-top:50px;">Categorías destacadas</h2>

    <div class="categories">
        <div class="category-box">
            <h3>Zapatillas deportivas</h3>
            <p>Rendimiento y comodidad.</p>
        </div>

        <div class="category-box">
            <h3>Casual & Streetwear</h3>
            <p>Estilo urbano para el día a día.</p>
        </div>

        <div class="category-box">
            <h3>Ediciones limitadas</h3>
            <p>Modelos exclusivos y coleccionables.</p>
        </div>
    </div>

    <!-- CTA FINAL -->
    <div style="text-align:center; margin:60px 0;">
        <a href="views/catalogo.php" class="btn btn-lg" style="font-size:20px;">Ver todos los productos</a>
    </div>

</div>

</body>
</html>
