<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Política de privacidad - Promvi Games</title>
    <link rel="stylesheet" href="css/privacidad.css">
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

    <h2>POLÍTICA DE PRIVACIDAD</h2>

</section>

<section class="contenido">
    <p>
        En Promvigames respetamos la privacidad de los usuarios que visitan nuestro
        sitio web. Nuestro deseo es garantizar que cualquier información personal
        recopilada de manera segura y conforme a la normativa vigente.
    </p>

    <p>
        Podemos recopilar información básica como:<br>

        - Datos de navegación mediante cookies<br>
        - Dirección de correo electrónico si el usuario contacta con nosotros<br>
        - Información técnica del dispositivo utilizado para acceder al sitio<br>
    </p>

    <p>
        Los datos recopilados se utilizan únicamente para:<br>

        - Mejorar el funcionamiento de la web<br>
        - Analizar el tráfico y uso de la página<br>
        - Responder a consultas realizadas por los usuarios<br>
    </p>

    <p>
        En <span class="prohibido">NINGÚN</span> caso se venden o comparten los datos personales con terceros sin
        el permiso del usuario.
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