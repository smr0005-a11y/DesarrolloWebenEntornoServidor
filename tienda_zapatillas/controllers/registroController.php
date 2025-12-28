<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Comprobar si el email ya existe
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        echo "Ya existe un usuario con ese email.";
        exit;
    }

    // Insertar usuario nuevo (rol cliente)
    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'cliente')");
    $stmt->execute([$nombre, $email, $password]);

    echo "Registro completado. Ahora puedes iniciar sesión.";
    echo "<br><a href='../views/login.php'>Ir al login</a>";
}
