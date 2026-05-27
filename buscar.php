<?php

$busqueda = strtolower($_GET['q']);

if (strpos($busqueda, "galeria") !== false || strpos($busqueda, "imagenes") !== false) {
    header("Location: galerias.php");
    exit();
}

if (strpos($busqueda, "contacto") !== false || strpos($busqueda, "soporte") !== false) {
    header("Location: contacto.php");
    exit();
}

if (strpos($busqueda, "proyecto") !== false || strpos($busqueda, "desarrollo") !== false) {
    header("Location: nuestro_proyecto.php");
    exit();
}

if (strpos($busqueda, "equipo") !== false || strpos($busqueda, "nosotros") !== false) {
    header("Location: quienes_somos.php");
    exit();
}

if (strpos($busqueda, "terminos") !== false || strpos($busqueda, "imagenes") !== false) {
    header("Location: terminos.php");
    exit();
}

if (strpos($busqueda, "desarrollo de videojuegos") !== false || strpos($busqueda, "imagenes") !== false) {
    header("Location: desarrollo_videojuegos.php");
    exit();
}

if (strpos($busqueda, "diseño de videojuegos") !== false || strpos($busqueda, "soporte") !== false) {
    header("Location: diseno_videojuegos.php");
    exit();
}

if (strpos($busqueda, "planes") !== false || strpos($busqueda, "desarrollo") !== false) {
    header("Location: planes.php");
    exit();
}

if (strpos($busqueda, "privacidad") !== false || strpos($busqueda, "nosotros") !== false) {
    header("Location: privacidad.php");
    exit();
}

if (strpos($busqueda, "suscripcion") !== false || strpos($busqueda, "imagenes") !== false) {
    header("Location: suscripciones.php");
    exit();
}

if (strpos($busqueda, "aviso legal") !== false || strpos($busqueda, "imagenes") !== false) {
    header("Location: aviso_legal.php");
    exit();
}

if (strpos($busqueda, "cookies") !== false || strpos($busqueda, "imagenes") !== false) {
    header("Location: cookies.php");
    exit();
}

header("Location: index.php");
exit();



