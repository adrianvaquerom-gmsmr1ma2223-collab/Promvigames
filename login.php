<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - PromviGames</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>
<div class="container">

    <div class="card">
        <h2>Cómo quieres iniciar sesión</h2>

        <button class="btn google">
            <img src="img/Google.png" class="google-icon">
                Iniciar sesión con Google
        </button>

        <button class="btn steam">
            <img src="img/SteamIcon.png" class="steam-icon">
                Iniciar sesión con Steam
        </button>

        <div class="separator">o</div>

        <form action="password.php" method="POST" class="email-form">
            <input type="text" name="email" placeholder="Correo electrónico" required>
            <button class="btn-primary">Continuar</button>
        </form>

        <p class="link">
            ¿No tienes cuenta? <a href="register.php">Regístrate</a>
        </p>
    </div>

</div>
</body>
</html>