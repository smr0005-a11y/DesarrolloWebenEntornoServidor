<?php
session_start();

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

if (isset($_GET["add"])) {
    $id = $_GET["add"];

    if (!isset($_SESSION["carrito"][$id])) {
        $_SESSION["carrito"][$id] = 1;
    } else {
        $_SESSION["carrito"][$id]++;
    }

    header("Location: ../views/catalogo.php");
    exit;
}

if (isset($_GET["remove"])) {
    $id = $_GET["remove"];

    if (isset($_SESSION["carrito"][$id])) {
        unset($_SESSION["carrito"][$id]);
    }

    header("Location: ../views/carrito.php");
    exit;
}
