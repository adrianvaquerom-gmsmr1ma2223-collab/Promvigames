<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Terminos de Seguridad - Promvi Games</title>
    <link rel="stylesheet" href="css/terminos.css">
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

    <h2>TÉRMINOS DE SEGURIDAD</h2>

</section>

<section class="contenido">
    <p>
        El uso de este sitio web implica la aceptación de las condiciones de seguridad
        y uso establecidas por Promvigames. El objetivo de estas normas es garantizar
        una navegación segura y proteger tanto a los usuarios como al contenido de la
        web.
    </p>

    <p>
        Los usuarios se comprometen a utilizar el sitio web de adecuadamente, evitando
        cualquier actividad capaz de dañar el funcionamiento del sistema o poner en
        riesgo la seguridad de la plataforma.
    </p>

    <p>
        Todo el contenido presente en esta web, (textos, imágenes, logotipos, etc), está
        protegido por derechos de propiedad intelectual.
    </p>

    <p>
        Queda <span class="prohibido">PROHIBIDA</span> la reproducción, distribución o
        modificación de este contenido sin el consentimiento del estudio.
    </p>

    <p>
        Promvigames adopta las medidas técnicas necesarias para garantizar la seguridad
        del sitio web y proteger la información almacenada frente a accesos no 
        autorizados.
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