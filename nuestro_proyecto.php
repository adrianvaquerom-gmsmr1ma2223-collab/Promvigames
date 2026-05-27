<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuestro proyecto - Promvi Games</title>
    <link rel="stylesheet" href="css/proyecto.css">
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

    <section class="banner">
        <h1>NUESTRO PROYECTO</h1>
    </section>

    <section class="contenido">
        <div class="resumen">
            <p>Actualmente estamos trabajando en un nuevo videojuego para PC</p>
            <img src="img/wtw-RedLogo.png" class="wtw">
        </div>

        <div class="texto">
            <p>
                WTW es un emocionante juego que combina los géneros de supervivencia y guerra, dando lugar a un
                género de supervivencia táctica sin igual. En PROMVI GAMES estamos comprometidos en crear un 
                videojuego único, y para ello hemos tomado la decisión de finalizar su desarrollo en colaboración
                con la comunidad.

                El acceso anticipado nos permite trabajar mano a mano con los jugadores, recopilando sus 
                comentarios y sugerencias para mejorar y perfeccionar el juego. Esta colaboración nos permitirá
                ofrecer una experiencia de juego inigualable y satisfacer las necesidades de los jugadores.

                AVISO: EL contenido de este juego posee violencia o gore frecuentes. Está pensado para gente
                entre los 15 y 18 años de edad.
            </p>
        </div>

    <section class="section">
        <h2>IMAGENES DEL JUEGO</h2>

        <div class="carrusel">
            <div class="slides">
                <img src="img/img-juego1.png">
                <img src="img/img-juego2.png">
                <img src="img/img-juego3.png">
                <img src="img/img-juego4.png">
            </div>
        </div>
    </section>

        <div class="Menu">
            <h2>MENÚ DEL JUEGO</h2>
            <img src="img/menu-inicio.png" class="img-menu">
        </div>

        <div class="Controles">
            <h2>CONTROLES</h2>
            <img src="img/Controles.png" class="img-controles">
        </div>

        <div class="descargar">
            <h2>DESCARGAR</h2>
            <a href="https://store.steampowered.com/app/1691480/World_Titans_War/?l=latam" target="_blank">
                <img src="img/Steam.png" class="steam">
            </a>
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