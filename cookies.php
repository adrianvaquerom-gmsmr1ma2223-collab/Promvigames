<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuración de Cookies - Promvi Games</title>
    <link rel="stylesheet" href="css/cookies.css">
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

    <h2>CONFIGURACIÓN DE COOKIES</h2>

</section>

<section class="contenido">

    <p>
        Utilizamos cookies para mejorar la experiencia de navegación de los usuarios,
        analizar el tráfico del sitio web y ofrecer contenido más relevante. Las
        cookies son pequeños archivos que se almacenan en el dispositivo del usuario
        y permiten recordar determinadas preferencias durante la navegación.<br>
        
        A continuación puedes configurar qué tipos de cookies deseas aceptar. Algunas
        cookies son necesarias para el funcionamiento del sitio web y no pueden
        desactivarse.
    </p>


    <h3>Cookies necesarias</h3>
    <p>
        Éstas permiten el funcionamiento básico del sitio web. Estas cookies garantizan
        que la página pueda cargarse correctamente y que los elementos esenciales de
        navegación funcionen de forma adecuada. No almacenan información personal
        identificable y son indispensables para el uso del sitio.
    </p>
    <button class="btn">Activar</button>

    <h3>Cookies analíticas</h3>
    <p>
        Ayudan a comprender cómo los visitantes interactúan con el sitio web. Recogen
        información anónima sobre el número de visitas, las páginas más consultadas y
        el comportamiento general de navegación. Gracias a estos datos podemos mejorar
        continuamente el rendimiento y la experiencia de usuario.
    </p>
    <button class="btn">Activar</button>

    <h3>Cookies de personalización</h3>
    <p>
        Permiten recordar las preferencias del usuario, como el idioma o la configuración
        seleccionada durante la navegación. Esto ayuda a ofrecer una experiencia más
        adaptada a cada visitante.
    </p>
    <button class="btn">Activar</button>

    <h3>Cookies de marketing</h3>
    <p>
        Estas cookies pueden utilizarse para mostrar contenido o información relacionada
        con los intereses del usuario. Su objetivo es ofrecer experiencias más relevantes
        basadas en la actividad de navegación. Promvigames no utiliza actualmente cookies
        de marketing, pero esta categoría se incluye para permitir futuras funcionalidades.
    </p>
    <button class="btn">Activar</button>

    <p>
        Los usuarios pueden modificar sus preferencias de cookies en cualquier momento
        accediendo nuevamente a esta sección desde el sitio web.<br>

        Para más información sobre cómo utilizamos las cookies, consulta nuestra Política
         de privacidad.
    </p>

    <div class="acciones">
        <button class="btn-sec">Guardar</button>
        <button class="btn-sec">Activar todas</button>
        <button class="btn-sec">Solo necesarias</button>
    </div>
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




