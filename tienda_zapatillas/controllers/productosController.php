<?php
require_once "../config/db.php";

// Crear producto
if (isset($_POST["crear"])) {

    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    $stmt = $conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $stock]);

    header("Location: ../views/productos.php");
    exit;
}

// Eliminar producto
if (isset($_GET["eliminar"])) {

    $id = $_GET["eliminar"];

    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: ../views/productos.php");
    exit;
}

// Editar producto
if (isset($_POST["editar"])) {

    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    $stmt = $conexion->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=? WHERE id=?");
    $stmt->execute([$nombre, $descripcion, $precio, $stock, $id]);

    header("Location: ../views/productos.php");
    exit;
}
