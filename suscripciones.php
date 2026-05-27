<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Suscripción y noticias - Promvi Games</title>
    <link rel="stylesheet" href="css/suscripcion.css">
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
    <h1>SUSCRIPCIÓN Y NOTICIAS</h1>
    <p>
        Mantente al día con las últimas novedades de Promvigames y el desarrollo de World
        Titans War.
    </p>
</section>

<section class="contenido">

    <div class="formulario">
        <h2>ÚNETE A NUESTRA COMUNIDAD</h2>

        <p>
            Recibe noticias sobre el desarrollo del juego, actualizaciones y acceso
            exclusivo directamente en tu correo.
        </p>

        <form method="POST">
            <input type="text" name="email" placeholder="Correo electrónico" required>

            <div class="botones">
                <button type="submit">Suscribirse</button>
                <button type="button">
                    <a href="planes.php">
                        Ver planes
                    </a>
                </button>
            </div>

            <label class="check">
                <input type="checkbox" required>
                Acepto recibir comunicaciones y la política de privacidad
            </label>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = htmlspecialchars($_POST["email"]);
            echo "<p class='mensaje'>Gracias por suscribirte: $email</p>";
        }
        ?>
    </div>

    <h2 class="titulo">ELEMENTOS DE DISEÑO</h2>

    <div class="noticias">

        <div class="card">
            <img src ="img/Noticia1.png">
            <p>
                Hemos implementado nuevas mecánicas de combate y mejorado el sistema de
                inteligencia artificial de las criaturas.
            </p>
        </div>

        <div class="card">
            <img src ="img/Noticia2.png">
            <p>
                Ya puedes descargar la versión inicial del juego y probar las primeras
                zonas del mundo abierto.
            </p>
        </div>

        <div class="card">
            <img src ="img/Noticia3.png">
            <p>
                La iluminación de los escenarios se han mejorado para que el juego tenga
                una buena resolución a la hora de jugar
            </p>
        </div>
    </div>

    <div class="redes">
        <p>Síguenos para no perderte ninguna novedad</p>

        <div class="icons">
            <img src="img/facebook.png">
            <img src="img/X-logo.png">
            <img src="img/instagram.png">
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


