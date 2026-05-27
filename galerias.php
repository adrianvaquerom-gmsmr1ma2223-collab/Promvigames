<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Galería - Promvi Games</title>
    <link rel="stylesheet" href="css/galerias.css">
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
    <h1>GALERÍA DEL JUEGO</h1>
    <p>
        Descubre los elementos clave de World Titans War a través de sus
        diferentes categorías visuales.
    </p>

    <select onchange="location = this.value;">
        <option value="#armamento">Armamento</option>
        <option value="#vehiculos">Vehículos</option>
        <option value="#aviacion">Aviación</option>
        <option value="#vestimenta">Vestimenta</option>
        <option value="#comercio">Comercio</option>
        <option value="#tanques">Tanques</option>
    </select>
</section>

<section class="contenido">
    <div class="galeria" id="armamento">
        <h2>ARMAMENTO</h2>
        <p>
            Equipamiento básico de combate utilizado por los jugadores para
            enfrentarse a enemigos y sobrevivir en el entorno hostil.
        </p>

        <div class="carrusel carrusel-7">
            <div class="slides">
                <img src="img/Armamento 1.png">
                <img src="img/Armamento 2.png">
                <img src="img/Armamento 3.png">
                <img src="img/Armamento 4.png">
                <img src="img/Armamento 5.png">
                <img src="img/Armamento 6.png">
                <img src="img/Armamento 7.png">
            </div>
        </div>
    </div>

    <div class="galeria" id="vehiculos">
        <h2>VEHÍCULOS</h2>
        <p>
            Medios de transporte terrestres que permiten recorrer el mundo
            abierto de forma más rápida y estratégica.
        </p>

        <div class="carrusel carrusel-3">
            <div class="slides">
                <img src="img/Vehiculos 1.png">
                <img src="img/Vehiculos 2.png">
                <img src="img/Vehiculos 3.png">
            </div>
        </div>
    </div>

    <div class="galeria" id="aviacion">
        <h2>AVIACIÓN</h2>
        <p>
            Sistemas aéreos que permiten explorar el entorno desde otra 
            perspectiva y desplazarse a grandes distancias.
        </p>

        <div class="carrusel carrusel-4">
            <div class="slides">
                <img src="img/Aviación 1.png">
                <img src="img/Aviación 2.png">
                <img src="img/Aviación 3.png">
                <img src="img/Aviación 4.png">
            </div>
        </div>
    </div>

    <div class="galeria" id="vestimenta">
        <h2>VESTIMENTA</h2>
        <p>
            Equipamiento del personaje que afecta a la protección, 
            movilidad y adaptación al entorno.
        </p>

        <div class="carrusel carrusel-8">
            <div class="slides">
                <img src="img/Vestimenta 1.png">
                <img src="img/Vestimenta 2.png">
                <img src="img/Vestimenta 3.png">
                <img src="img/Vestimenta 4.png">
                <img src="img/Vestimenta 5.png">
                <img src="img/Vestimenta 6.png">
                <img src="img/Vestimenta 7.png">
                <img src="img/Vestimenta 8.png">
            </div>
        </div>
    </div>

    <div class="galeria" id="comercio">
        <h2>COMERCIO</h2>
        <p>
            Sistema de intercambio de recursos y objetos dentro del
            juego.
        </p>

        <div class="carrusel carrusel-3">
            <div class="slides">
                <img src="img/Comercio 1.png">
                <img src="img/Comercio 2.png">
                <img src="img/Comercio 3.png">
            </div>
        </div>
    </div>

    <div class="galeria" id="tanques">
        <h2>TANQUES</h2>
        <p>
            Vehículos blindados que los jugadores pueden utilizar para
            enfrentarse a enemigos más poderosos o participar en
            combates intensos.
        </p>

        <div class="carrusel carrusel-2">
            <div class="slides">
                <img src="img/Tanque 1.png">
                <img src="img/Tanque 2.png">
            </div>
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