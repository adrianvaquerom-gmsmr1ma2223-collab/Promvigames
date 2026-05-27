<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>
<div class="container">

    <div class="card">
        <h2>Verifica que eres tú</h2>
        <p>Se ha enviado un código a tu correo</p>

        <form action="index.php" method="POST">

            <div class="code">
                <input maxlength="1">
                <input maxlength="1">
                <input maxlength="1">
                <input maxlength="1">
                <input maxlength="1">
            </div>

            <button class="btn-primary">Confirmar</button>
        </form>

    </div>

</div>
</body>
</html>