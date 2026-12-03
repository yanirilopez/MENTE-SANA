<?php
/**
 * Página de Ayuda (Mente Sana AYAX)
 *
 * Muestra el formulario para que un estudiante pida apoyo: nombre, edad,
 * carrera técnica, correo, mensaje y la aceptación del uso de sus datos. Al
 * presionar "Registrarse", los datos se envían a procesar_formulario.php.
 *
 * Para proteger el formulario se crea un token CSRF (un código secreto que
 * se guarda en la sesión y viaja en un campo oculto). procesar_formulario.php
 * lo compara para comprobar que el envío viene de esta página.
 *
 * Nombres: esta página no tiene variables de más de una palabra. El nombre
 * csrf_token no se cambia a camelCase porque procesar_formulario.php lo
 * lee con ese mismo nombre. Los campos del formulario son nombre, edad,
 * carrera, correo, mensaje y consentimiento.
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 *
 * @param string $_SESSION['csrf_token'] Token de seguridad; se crea si no
 *                                       existe
 * @return void Muestra la página; el formulario se envía a
 *              procesar_formulario.php
 */

session_start();

/**
 * Si todavía no existe el token CSRF en la sesión, se genera uno nuevo con
 * 32 bytes aleatorios convertidos a texto (bin2hex).
 */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!--
    Formulario con el campo oculto del token CSRF.
    htmlspecialchars evita que el valor rompa el código HTML.
-->
<form action="procesar_formulario.php" method="post">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud Mental Ayax</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <!--
        Encabezado
        Barra de navegación con el logo, el nombre de la empresa y el menú.
        La página actual se marca con la clase "activo".
    -->
    <header>
        <nav class="navbar">

            <!-- Logo a la izquierda -->
            <a href="index.html" class="logo">
                <img src="logo2.png" alt="Logo de la empresa">
            </a>

            <div class="nombre_empresa">
                <p>
                    <span class="nombre-principal">Mente Sana</span>
                    <span class="nombre-marca">AYAX </span>
                    <span class="nombre-subtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Enlaces a la derecha -->
            <ul class="menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="test.html">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html">Salud Física</a></li>
                <li><a href="Consejos.html">Consejos</a></li>
                <li><a href="Ayuda.php" class="activo">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>
            </ul>

        </nav>
    </header>

    <main>
        <section class="contenido-ayuda">

            <!-- Imagen a la izquierda -->
            <div class="imagen-ayuda">
                <img src="ayuda_imagen.jpg" alt="Imagen de ayuda">
            </div>

            <!-- Texto a la derecha -->
            <div class="texto-ayuda">
                <h1>No estás solo</h1>

                <h3>
                    Pedir ayuda también es una forma
                    de cuidarte.
                </h3>

                <p>
                    Si te sientes triste, abrumado o con dificultades
                    para manejar tus emociones. Para recibir ayuda
                    puedes registrarte, y nos pondremos en contacto contigo.
                </p>
            </div>

            <!--
                Formulario de solicitud de ayuda
                Todos los campos son obligatorios. La edad solo permite de
                14 a 20 años.
            -->
            <div class="formulario-ayuda">

                <form action="procesar_formulario.php" method="post">

                    <div class="fila-campo">
                        <label for="nombre">Nombre:</label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            placeholder="Escribe tu nombre"
                            required>
                    </div>

                    <div class="fila-campo">
                        <label for="edad">Edad:</label>
                        <input
                            type="number"
                            id="edad"
                            name="edad"
                            min="14"
                            max="20"
                            value="17"
                            required>
                    </div>

                    <div class="fila-campo">
                        <label for="carrera">Carrera Técnica:</label>
                        <select id="carrera" name="carrera">
                            <option value="Po">Programación 🖥️</option>
                            <option value="Dgd">
                                Diseño Gráfico Digital 🖌️
                            </option>
                            <option value="Do">
                                Desarrollo Organizacional 🗃️
                            </option>
                            <option value="Ec">Electrónica 🔌</option>
                            <option value="Mc">Mecatrónica 🤖</option>
                            <option value="Smec">
                                Soporte y Gestión de Tecnologías de la
                                Información 🧑‍🔧
                            </option>
                        </select>
                    </div>

                    <div class="fila-campo">
                        <label for="correo">Correo Electrónico:</label>
                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            placeholder="Escribe tu correo electrónico"
                            required>
                    </div>

                    <div class="fila-campo">
                        <label for="mensaje">Mensaje:</label>
                        <textarea
                            id="mensaje"
                            name="mensaje"
                            rows="3"
                            placeholder="Escribe tus proyectadas"
                            required></textarea>
                    </div>

                    <!-- Aceptación del uso de los datos (obligatoria) -->
                    <div class="consentimiento">
                        <input
                            type="checkbox"
                            name="consentimiento"
                            id="consentimiento"
                            value="1"
                            required>

                        <label for="consentimiento">
                            Acepto el uso de mis datos para atender esta
                            solicitud.
                        </label>
                    </div>

                    <div class="fila-boton">
                        <button type="submit" class="Boton_ayuda">
                            Registrarse
                        </button>
                    </div>

                </form>
            </div>

        </section>
    </main>

    <!-- Pie de página -->
    <footer>
        <div class="footer-marca">
            Mente Sana <span>AYAX · LOMS</span>
        </div>

        <p class="footer-frase">
            Cuidar tu mente es parte de tu bienestar.
        </p>

        <div class="footer-linea"></div>

        <p class="footer-copy">
            © 2026 Mente Sana AYAX · LOMS
            · Todos los derechos reservados.
        </p>
    </footer>
