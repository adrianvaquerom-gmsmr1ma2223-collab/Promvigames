<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diseño de videojuegos - Promvi Games</title>
    <link rel="stylesheet" href="css/diseno_juego.css">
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
    <h1>DISEÑO DE VIDEOJUEGOS</h1>
    <p>
        Creación de mundos, mecánicas y experiencias interactivas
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
            Este es uno de los pilares fundamentales del trabajo que realizamos en Promvigames. 
            Este proceso implica la planificación de las mecánicas, la estructura del mundo del
            juego y la experiencia que tendrá el jugador durante su partida.
        </p>

        <p>
            Nuestro equipo comienza cada proyecto con una fase de conceptualización en la que se
            definen los elementos principales del juego: el tipo de experiencia que se quiere 
            ofrecer, el estilo visual, la ambientación y la narrativa que acompañará al jugador
            durante la aventura.
        </p>

        <p>
            A partir de esta base, se diseñan los sistemas de juego y las dinámicas que permitirán
            que el jugador interactúe con el mundo virtual. Esto incluye la creación de niveles, la
            definición de objetivos y retos, así como el equilibrio entre dificultad, progresión y
            exploración.
        </p>
        <p>
            El objetivo final del diseño es crear una experiencia coherente y atractiva que invite
            al jugador a seguir descubriendo el mundo del juego.
        </p>
    </div>

    <h2 class="titulo">ELEMENTOS DE DISEÑO</h2>

    <div class="grid">

        <div class="card">
            <img src ="img/Diseno_niveles.png">
            <h3>Diseño de niveles</h3>
            <p>
                Planificación de los espacios que el jugador explorará, asegurando que cada zona 
                ofrezca retos, descubrimientos y una progresión interesante.
            </p>
        </div>

        <div class="card">
            <img src ="img/Diseno_narrativo.png">
            <h3>Diseño narrativo</h3>
            <p>
                Creación de la historia, los personajes y el contexto que dan sentido al mundo 
                del juego.
            </p>
        </div>

        <div class="card">
            <img src ="img/Mecanicas.png">
            <h3>Mecánicas de juego</h3>
            <p>
                Definición de las acciones que el jugador puede realizar y de cómo interactúa con
                el entorno.
            </p>
        </div>

        <div class="card">
            <img src ="img/UX_jugador.png">
            <h3>Experiencia del jugador</h3>
            <p>
                Diseño de la interfaz, controles y flujo de juego para garantizar que la experiencia
                resulte intuitiva y satisfactoria.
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
