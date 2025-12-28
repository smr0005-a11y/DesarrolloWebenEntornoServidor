<?php include "partials/header.php"; ?>

<?php
// NO repetir session_start() porque ya está en header.php
?>

<div class="container" style="max-width: 400px;">

    <h2>Registro de usuario</h2>

    <form action="../controllers/registroController.php" method="POST">

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Registrarse</button>

    </form>

</div>
