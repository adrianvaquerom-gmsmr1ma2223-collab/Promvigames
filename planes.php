<?php
$planes = [
    [
        "nombre" => "NOVATO",
        "precio" => "0,99 € / Mes",
        "beneficios" => [
            "Acceso a noticias del juego",
            "Seguimiento del desarrollo",
            "Acceso a la comunidad"
        ]
    ],
    [
        "nombre" => "EXPLORADOR",
        "precio" => "9,99 € / Mes",
        "beneficios" => [
            "Todo el plan básico",
            "Acceso a beta privada",
            "Contenido exclusivo sin anuncios",
            "Noticias antes de su salida"
        ]
    ],
    [
        "nombre" => "VETERANO",
        "precio" => "19,99 € / Mes",
        "beneficios" => [
            "Todo el plan anterior",
            "Acceso anticipado",
            "Recompensas dentro del juego",
            "Eventos exclusivos"
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planes de suscripción</title>
    <link rel="stylesheet" href="css/planes.css">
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

<section class="banner banner-planes">
    <h1>PLANES DE SUSCRIPCIÓN</h1>
    <p>
        Mantente al día con las últimas novedades de PromviGames
        y el desarrollo de nuestros videojuegos.
    </p>
</section>

<section class="planes">

    <h2>PLANES DISPONIBLES</h2>

    <div class="grid-planes">
        <?php foreach($planes as $plan): ?>
            <div class="card-plan">
                <h3><?php echo $plan["nombre"]; ?></h3>
                <p class="precio"><?php echo $plan["precio"]; ?></p>

                <ul>
                    <?php foreach($plan["beneficios"] as $b): ?>
                        <li><?php echo $b; ?></li>
                    <?php endforeach; ?>
                </ul>

                <button class="btn-comprar">Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>

    <p class="nota">
        Puedes cancelar tu suscripción en cualquier momento. Los
        beneficios pueden variar durante el desarrollo del proyecto.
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