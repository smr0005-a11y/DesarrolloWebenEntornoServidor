<?php
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    // Buscar usuario por email
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {

        // Comparar contraseña (por ahora sin hash)
        if ($password == $usuario["password"]) {

            // Guardar datos en sesión
            $_SESSION["usuario"] = [
                "id" => $usuario["id"],
                "nombre" => $usuario["nombre"],
                "rol" => $usuario["rol"]
            ];

            // Redirigir según rol
            if ($usuario["rol"] == "admin") {
                header("Location: ../views/admin.php");
            } else {
                header("Location: ../index.php");
            }
            exit;

        } else {
            echo "Contraseña incorrecta";
        }

    } else {
        echo "No existe un usuario con ese email";
    }
}
