<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Desarrollo tecnológico - Promvi Games</title>
    <link rel="stylesheet" href="css/desarrollo.css">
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
    <h1>DESARROLLO TECNOLÓGICO</h1>
    <p>
        Implementación de ideas a través de la programación y el uso de motores de juego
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

            El desarrollo tecnológico es la etapa en la que las ideas y conceptos del diseño se
            transforman en un videojuego funcional. En Promvigames utilizamos herramientas y 
            motores de desarrollo profesionales que nos permiten crear mundos interactivos 
            complejos y optimizados.
        </p>

        <p>
            Trabajamos principalmente con motores como Unity y Unreal Engine, plataformas ampliamente
            utilizadas en la industria del videojuego. Estos motores permiten desarrollar
            gráficos avanzados, sistemas de físicas realistas y mecánicas de juego complejas.
        </p>

        <p>
            Durante el desarrollo, el equipo implementa los sistemas de programación necesarios
            para que el juego funcione correctamente. Esto incluye la creación de inteligencia
            artificial para los enemigos, la gestión de físicas del entorno, el control del jugador
            y la optimización del rendimiento del juego.
        </p>
        <p>
            El objetivo de esta fase es garantizar que todas las mecánicas diseñadas funcionen de
            manera fluida y que el juego pueda ofrecer una experiencia estable y de calidad.
        </p>
    </div>

    <h2 class="titulo">HERRAMIENTAS UTILIZADAS</h2>

    <div class="herramientas">
        
        <div class="tool">
            <img src ="img/Unity-Icon.png">
            <h3>Unity</h3>
            <p>
                Es un motor de desarrollo que permite crear videojuegos para múltiples plataformas
                utilizando el lenguaje de programación C#.
            </p>
        </div>

        <div class="tool">
            <img src ="img/Unreal_Engine.png">
            <h3>Unreal Engine</h3>
            <p>
                Motor gráfico avanzado que ofrece herramientas potentes para la creación de entornos
                detallados y sistemas complejos de juego.
            </p>
        </div>

        <div class="tool">
            <img src ="img/Cplus.png">
            <h3>C#</h3>
            <p>
                Lenguaje utilizado para implementar la lógica del juego, controlar los sistemas y 
                gestionar la interacción del jugador.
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

