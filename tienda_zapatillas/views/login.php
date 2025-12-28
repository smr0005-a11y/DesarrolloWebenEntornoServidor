<?php include "partials/header.php"; ?>

<div class="container" style="max-width: 400px;">

    <h2>Iniciar sesión</h2>

    <form action="../controllers/loginController.php" method="POST">

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Entrar</button>

    </form>

</div>
