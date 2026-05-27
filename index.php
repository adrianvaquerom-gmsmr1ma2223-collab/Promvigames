<?php
session_start();

if (isset($_GET['cookies'])) {

    if ($_GET['cookies'] == "aceptar") {
        setcookie("cookies_aceptadas", "true", time() + (86400 * 30), "/");
    }

    if ($_GET['cookies'] == "rechazar") {
        setcookie("cookies_aceptadas", "false", time() + (86400 * 30), "/");
    }

    header("Location: index.php");
    exit();
}

$mostrarCookies = !isset($_COOKIE['cookies_aceptadas']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Promvi Games</title>
    <link rel="stylesheet" href="css/diseno.css">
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
    <img class = "logo" src = "img/PG-BlueLogo.png">
    <h2>Estudio independiente de desarrollo de videojuegos</h2>
    <p>Creemos mundos interactivos donde cada jugador puede escribir su propia historia.</p>
</section>

<section class="section">
    <div class="carrusel">
        <div class="slides">
            <img src="img/Carrusel-1.png">
            <img src="img/Carrusel-2.png">
            <img src="img/Carrusel-3.png">
            <img src="img/Carrusel-4.png">
        </div>
    </div>
</section>

<section class="section">
    <h2>Características del estudio</h2>

    <div class="botones">

        <a href="diseno_videojuegos.php" class="boton">
            <img src="img/Diseno.png" class="boton-img">
            <p>Diseño de videojuegos</p>
        </a>

        <a href="desarrollo_videojuegos.php" class="boton">
            <img src="img/Desarrollo.png" class="boton-img">
            <p>Desarrollo tecnológico</p>
        </a>

        <a href="experiencias_inmersivas.php" class="boton">
            <img src="img/UX.png" class="boton-img">
            <p>Experiencias inmersivas</p>
        </a>

    </div>
</section>

<section class="section">
    <p class="red-info">Sigue el desarrollo de nuestros juegos y descubre las novedades</p>

    <div class="redes">
        <a href="#"><img src="img/Facebook.png" alt="Facebook"></a>
        <a href="#"><img src="img/X-logo.png" alt="X"></a>
        <a href="#"><img src="img/Instagram.png" alt="Instagram"></a>
    </div>
</section>

<section class="section">
    <h3>Contacto</h3>
    <p class="contacto-info">Si quieres colaborar con nosotros o saber más sobre nuestros proyectos, escríbenos.</p>
    <p>info@promvigames.com</p>
</section>


<section class="section">
    <h4>Suscríbete</h4>
    <p class="suscripcion-info">Suscribete y no te pierdas ninguna novedad sobre nuestro proyecto</p>
        <a href="suscripciones.php">Suscripciones y noticias</a>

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

<?php if ($mostrarCookies): ?>
<div class="cookies">
    <p>
        Utilizamos cookies para mejorar tu experiencia, analizar el tráfico y personalizar el contenido.
    </p>

    <div class="cookies-botones">
        <a href="?cookies=configurar" class="btn-cookie">Configurar</a>
        <a href="?cookies=rechazar" class="btn-cookie">Rechazar</a>
        <a href="?cookies=aceptar" class="btn-cookie aceptar">Aceptar</a>
    </div>
</div>
<?php endif; ?>

</body>
</html>