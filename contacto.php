<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];
    $privacidad = isset($_POST['privacidad']) ? 1 : 0;

    $sql = "INSERT INTO contacto (nombre, email, asunto, mensaje, acepta_privacidad)
            VALUES ('$nombre', '$email', '$asunto', '$mensaje', '$privacidad')";

    if ($conexion->query($sql)) {
        $ok = "Mensaje enviado correctamente";
    } else {
        $error = "Error al enviar";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - Promvi Games</title>
    <link rel="stylesheet" href="css/contacto.css">
</head>

<body>
    <header class="header">
    <div class="nav">

        <div class="menu">
            <a href="index.php">Inicio</a>
            <a href="quienes_somos.php">Quiénes somos</a>
            <a href="nuestro_proyecto.php">Nuestro proyecto</a>
        </div>

        <form action="buscar.php" method="GET" class="search-box">
            <input type="text" placeholder="Buscar..." name="q">
            <button>🔍</button>
        </form>

        <div class="auth">
            <a href="login.php">Inicia sesión</a>
            <a href="register.php" class="btn-register">Regístrate</a>
        </div>

    </div>
</header>

<?php if (isset($_GET['error'])): ?>
    <div class="error-busqueda">
        No se ha encontrado ningún resultado para tu búsqueda
    </div>
<?php endif; ?>

<section class="hero">
    <h1>
        <img src="img/PGamesWhiteLogo.png" class="logo">
    </h1>
    <h2>CONTÁCTANOS</h2>
    <p>
        Si deseas colaborar con nosotros o saber más sobre nuestros proyectos,
        puedes enviarnos un mensaje.
    </p>
</section>

<section class="contacto">

    <?php if(isset($ok)) echo "<p class='ok'>$ok</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" class="form">

        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="text" name="telefono" placeholder="Nº de teléfono">
        <input type="text" name="asunto" placeholder="Asunto">

        <textarea name="mensaje" placeholder="Escribe tu mensaje..." required></textarea>

        <label class="check">
            <input type="checkbox" name="privacidad" required>
            Acepto la política de privacidad
        </label>

        <button class="btn">Enviar</button>

    </form>

    <p class="info">
        También puedes contactar con nosotros en<br>
        <strong>info@promvigames.com</strong>
    </p>

</section>

<footer class="footer">
    <div class="footer-links">
        <a href="privacidad.php">Política de privacidad</a>
        <a href="cookies.php">Configuración de cookies</a>
        <a href="contacto.php">Contacto</a>
        <a href="terminos.php">Términos de seguridad</a>
        <a href="aviso_legal.php">Aviso legal</a>
        <p>Promvigames © 2025</p>
    </div>
</footer>
</body>
</html>