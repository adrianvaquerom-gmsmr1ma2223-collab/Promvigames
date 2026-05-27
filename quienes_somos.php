<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Quiénes somos - Promvi Games</title>
    <link rel="stylesheet" href="css/quienes.css">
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
            <h1>QUIÉNES SOMOS</h1>
        </section>
        <section class="hero">
            <div class="bloque">
                <div class="texto">
                    <h2>Nuestro estudio</h2>
                        <p>
                            Promvigames es un estudio independiente dedicado al diseño y desarrollo de videojuegos. Nuestro objetivo es 
                            crear experiencias interactivas que combinen narrativa, exploración y acción para ofrecer mundos únicos a los
                            jugadores.
                        </p>
                        
                        <p>
                            Desde nuestros inicios, hemos apostado por la creatividad y la innovación como pilares fundamentales del desarrollo.
                            Cada proyecto que realizamos busca aportar algo nuevo al jugador, ya sea a través de mecánicas originales, 
                            ambientaciones cuidadosamente diseñadas o sistemas de juego que permitan diferentes formas de interactuar con el entorno.<br>

                            Nuestro enfoque se centra en construir experiencias que resulten memorables. Para ello, combinamos diseño artístico, 
                            desarrollo tecnológico y una planificación detallada del gameplay que permita a los jugadores sentirse parte del mundo 
                            que exploran.
                        </p>
                </div>

                <div class="imagen">
                    <img src="img/LogoFondo.png">
                </div>
            </div>

            <div class="bloque-texto-1">
                <h2>Meta principal</h2>
                    <p>
                        Nuestra meta es crear videojuegos que ofrezcan experiencias profundas y envolventes para los jugadores. Buscamos desarrollar 
                        mundos interactivos en los que cada usuario pueda descubrir nuevas historias, enfrentarse a retos interesantes y experimentar
                        una sensación constante de exploración.<br>

                        Trabajamos para que cada juego combine una narrativa sólida con mecánicas dinámicas que mantengan el interés del jugador 
                        durante toda la experiencia. Para lograrlo, nuestro equipo presta especial atención a los detalles del diseño, la ambientación
                        y el equilibrio del gameplay. Nuestro objetivo es que cada proyecto refleje pasión por el desarrollo de videojuegos y un 
                        compromiso constante con la calidad.
                    </p>
            </div>

            <div class="bloque-texto-2">
                <h2>Nuestra visión</h2>
                    <p>
                        A largo plazo, Promvigames aspira a consolidarse como un estudio reconocido por la calidad de sus videojuegos y por su 
                        capacidad para crear universos interactivos únicos. Queremos que nuestros proyectos destaquen por su identidad propia, su 
                        creatividad y su capacidad para ofrecer experiencias diferentes dentro del mundo del videojuego independiente.<br>

                        Creemos que el futuro del desarrollo de videojuegos se encuentra en la combinación de nuevas tecnologías con ideas originales.
                        Por ello, buscamos seguir explorando nuevas herramientas y metodologías que nos permitan mejorar continuamente nuestros 
                        proyectos.
                    </p>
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