<?php
$email = $_POST['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contraseña</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>
<div class="container">

    <div class="card">
        <h2>Introduce tu contraseña</h2>

        <form action="verify.php" method="POST">
            <input type="hidden" name="email" value="<?php echo $email; ?>">

            <input type="password" name="pass" placeholder="Contraseña" required>
            <input type="password" placeholder="Confirmar contraseña">

            <button class="btn-primary">Confirmar</button>
        </form>