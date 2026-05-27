<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aviso Legal - Promvi Games</title>
    <link rel="stylesheet" href="css/aviso_legal.css">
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

    <h2>AVISO LEGAL</h2>

</section>

<section class="contenido">
    
    <h3>Información general</h3>
    <p>
        Este aviso legal regula el acceso, navegación y uso de la web, estudio dedicado al
        diseño, desarrollo de videojuegos y experiencias interactivas.<br>

        El acceso a esta página  implica la aceptación plena y sin reservas de todas las
        condiciones establecidas en este documento. Si el usuario no está de acuerdo con
        alguno de los términos aquí descritos, deberá abstenerse de utilizar el sitio web.<br>

        La meta de esta página es proporcionar información sobre los proyectos desarrollados
        por Promvigames, así como ofrecer a los usuarios un canal de comunicación con el
        estudio y facilitar el acceso a contenido relacionado con el desarrollo de videojuegos.
    </p>

    <h3>Datos de contacto</h3>
    <p>
        Correo electrónico: info@promvigames.com<br>
        Teléfono: +34 654 896 417<br>

        Se reserva el derecho de modificar, actualizar o eliminar cualquier contenido del sitio
        web sin previo aviso cuando lo considere necesario para mejorar la información ofrecida
        o garantizar el correcto funcionamiento de la página.
    </p>

    <h3>Condiciones de uso</h3>
    <p>
        El usuario se compromete a utilizar este sitio web de manera responsable, respetando la
        legislación vigente y las normas establecidas en este aviso legal.<br>
        
        Queda expresamente prohibido realizar cualquier actividad que pueda perjudicar el 
        funcionamiento del sitio web o que pueda afectar a otros usuarios.<br>
        
        Entre otras acciones, el usuario tiene prohibido:<br>
        - Utilizar el sitio web con fines ilícitos o contrarios a la buena fe.<br>
        - Introducir virus informáticos o programas maliciosos que puedan dañar los sistemas del sitio.<br>
        - Intentar acceder de forma no autorizada a las bases de datos o sistemas internos del sitio web.<br>
        - Utilizar el contenido del sitio para fines comerciales sin autorización.<br>

        Promvigames restringirá o bloqueará el acceso a cualquier usuario que incumpla estas 
        normas.
    </p>

    <h3>Propiedad intelectual e industrial</h3>
    <p>
        Todos los contenidos presentes en este sitio web, incluyendo textos, imágenes,
        logotipos, gráficos, elementos visuales, diseños, interfaces y materiales 
        relacionados con los videojuegos desarrollados por Promvigames, están protegidos
        por derechos de propiedad intelectual e industrial.<br>

        Estos contenidos pertenecen a Promvigames o a sus respectivos autores y no pueden
        ser utilizados sin autorización expresa.<br>

        Queda prohibida la reproducción, distribución, modificación o utilización de
        cualquier contenido del sitio web con fines comerciales o públicos sin el 
        consentimiento previo del titular.<br>

        Asimismo, los videojuegos, conceptos, personajes, entornos y materiales visuales
        mostrados en esta web forman parte de proyectos creativos protegidos por la
        legislación vigente.
    </p>

    <h3>Responsabilidad del contenido</h3>
    <p>
        Promvigames trabaja para mantener la información de esta web actualizada y libre de
        errores. No obstante, no se puede garantizar que todos los contenidos estén siempre
        completamente actualizados o libres de imprecisiones.<br>

        Por ello, Promvigames no se responsabiliza de los posibles daños derivados del uso
        de la información publicada en este sitio web.<br>

        El estudio tampoco garantiza la disponibilidad continua del sitio web, ya que pueden
        producirse interrupciones temporales por motivos técnicos, mantenimiento o causas
        externas.<br>

        En caso de detectarse errores en el contenido, Promvigames se compromete a corregirlos
        en el menor tiempo posible.
    </p>

    <h3>Enlaces externos</h3>
    <p>
        Este sitio web puede incluir enlaces a páginas externas, redes sociales u otras
        plataformas relacionadas con los proyectos desarrollados por Promvigames.<br>

        Estos enlaces se proporcionan únicamente con fines informativos y para facilitar el
        acceso a contenido adicional.<br>

        Promvigames no controla ni se responsabiliza del contenido, políticas de privacidad o
        condiciones de uso de los sitios web externos a los que se pueda acceder a través de
        dichos enlaces.<br>

        Se recomienda a los usuarios revisar las condiciones legales de cualquier sitio externo
        que visiten.
    </p>

    <h3>Protección de datos</h3>
    <p>
        Promvigames respeta la privacidad de los usuarios y se compromete a proteger los datos
        personales que puedan ser proporcionados a través del sitio web.<br>

        Los datos personales que los usuarios faciliten, por ejemplo mediante el formulario de
        contacto, serán utilizados únicamente para gestionar la comunicación con el usuario y
        responder a las consultas realizadas.<br>

        Promvigames no venderá ni compartirá los datos personales de los usuarios con terceros
        sin su consentimiento, salvo en los casos en que sea obligatorio por ley.<br>

        Para obtener más información sobre el tratamiento de datos personales, los usuarios pueden
        consultar la Política de Privacidad disponible en este sitio web.<br>
    </p>

    <h3>Seguridad del sitio web</h3>
    <p>
        Promvigames adopta las medidas técnicas y organizativas necesarias para proteger el sitio
        web y la información que contiene frente a accesos no autorizados, pérdidas o manipulaciones
        indebidas.<br>

        No obstante, debido a la naturaleza de Internet, no se puede garantizar una seguridad absoluta
        en las comunicaciones electrónicas.<br>

        El usuario se compromete a utilizar el sitio web de forma responsable y a no realizar acciones
        que puedan comprometer la seguridad del sistema.<br>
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



