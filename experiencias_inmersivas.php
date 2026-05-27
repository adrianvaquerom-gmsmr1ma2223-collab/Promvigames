<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Experiencias inmersivas - Promvi Games</title>
    <link rel="stylesheet" href="css/experiencias.css">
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
    <h1>EXPERIENCIAS INMERSIVAS</h1>
    <p>
        Diseñamos universos interactivos que hacen que cada jugador forme parte de la historia.
    </p>

    <select onchange="location = this.value;" class="desplegable">
        <option value="">Elige una opción</option>
        <option value="diseno_videojuegos.php" class="opcion">Diseño de videojuegos</option>
        <option value="desarrollo_videojuegos.php" class="opcion">Desarrollo tecnológico</option>
        <option value="experiencias_inmersivas.php" class="opcion">Experiencias inmersivas</option>
    </select>
</section>

<section class="contenido">
    <div class="texto">
        <p>
            Uno de nuestros objetivos es crear experiencias inmersivas que permitan al jugador 
            sentirse parte del mundo del juego. Para lograrlo, combinamos diseño artístico, 
            sonido, narrativa y mecánicas de juego en un mismo entorno interactivo.
        </p>

        <p>
            La inmersión del jugador se consigue cuando todos los elementos del juego trabajan
            juntos para crear una sensación de coherencia y realismo dentro del universo virtual.
            Desde el diseño de los escenarios hasta el comportamiento de los personajes, cada 
            detalle contribuye a construir una experiencia envolvente.
        </p>

        <p>
            Nuestros proyectos buscan ofrecer mundos abiertos y dinámicos en los que el jugador
            pueda explorar libremente, descubrir historias ocultas y enfrentarse a distintos
            desafíos.
        </p>
    </div>

    <section class="section">
        <h2>CARACTERÍSTICAS DE LA EXPERIENCIA</h2>

        <div class="carrusel carrusel-4">
            <div class="slides">
                <img src="img/Exploracion.png">
                <img src="img/Mundo_interactivos.png">
                <img src="img/IA.png">
                <img src="img/Combate.png">
            </div>
        </div>
    </section>

    <div class="features">

        <div class="feature">
            <h3>Mundos abiertos e interactivos</h3>
            <p>
                Los jugadores pueden recorrer diferentes zonas del mundo del juego descubriendo
                secretos, recursos y nuevas áreas.

                Los entornos están diseñados para reaccionar a las acciones del jugador, creando
                una sensación de dinamismo.
            </p>
        </div>

        <div class="feature">
            <h3>Inteligencia artificial</h3>
            <p>
                Los enemigos y criaturas del juego cuentan con comportamientos que se adaptan a
                las decisiones del jugador.
            </p>
        </div>

        <div class="feature">
            <h3>Combate dinámico</h3>
            <p>
                Los sistemas de combate están diseñados para ofrecer enfrentamientos intensos y
                variados.
            </p>
        </div>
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