<?php include "partials/header.php"; ?>

<?php
// Solo admins
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] != "admin") {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

// Obtener todos los usuarios
$stmt = $conexion->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">

    <h2>Gestión de Usuarios</h2>

    <div style="margin-bottom: 20px;">
        <a href="admin.php" class="btn">Volver al panel</a>
        <a href="usuario_nuevo.php" class="btn">Añadir usuario</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= $u["id"] ?></td>
                <td><?= $u["nombre"] ?></td>
                <td><?= $u["email"] ?></td>
                <td><?= $u["rol"] ?></td>
                <td>
                    <a class="btn" href="usuario_editar.php?id=<?= $u["id"] ?>">Editar</a>
                    <a class="btn" href="../controllers/usuariosController.php?eliminar=<?= $u["id"] ?>">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>
