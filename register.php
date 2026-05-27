<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>
<div class="container">

    <div class="card">
        <h2>Crear cuenta</h2>

        <form action="verify.php" method="POST">
            <input type="text" name="user" placeholder="Nombre de usuario" required>
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="password" name="pass" placeholder="Contraseña" required>
            
            <button class="btn-primary">Registrarse</button>
        </form>

    </div>

</div>
</body>
</html>