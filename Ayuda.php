<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>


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

            <h3>Pedir ayuda también es una forma
                de cuidarte.</h3>

            <p>
                Si te sientes triste, abrumado o con dificultades
                para manejar tus emociones. Para recibir ayuda
                puedes registrarte, y nos pondremos en contacto contigo.
            </p>
        </div>

        <!-- Formulario -->
      
<div class="formulario-ayuda">

    <form action="procesar_formulario.php" method="post">

        <div class="fila-campo">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"
                placeholder="Escribe tu nombre" required>
        </div>

        <div class="fila-campo">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad"
                min="14" max="20" value="17" required>
        </div>

        <div class="fila-campo">
            <label for="carrera">Carrera Técnica:</label>
            <select id="carrera" name="carrera">
                <option value="Po">Programación 🖥️</option>
                <option value="Dgd">Diseño Gráfico Digital 🖌️</option>
                <option value="Do">Desarrollo Organizacional 🗃️</option>
                <option value="Ec">Electrónica 🔌</option>
                <option value="Mc">Mecatrónica 🤖</option>
                <option value="Smec">Soporte y Gestión de Tecnologías de la Información 🧑‍🔧</option>
            </select>
        </div>

        <div class="fila-campo">
            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo"
                placeholder="Escribe tu correo electrónico" required>
        </div>

        <div class="fila-campo">
            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje" rows="3"
                placeholder="Escribe tus proyectadas" required></textarea>
        </div>
            <div class="consentimiento">
            <input type="checkbox"
                   name="consentimiento"
                   id="consentimiento"
                   value="1"
                   required>

            <label for="consentimiento">
                Acepto el uso de mis datos para atender esta solicitud.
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
