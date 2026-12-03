# Mente Sana AYAX

**Autora:** Liz Yaniri Lopez Martinez

## ¿De qué trata mi proyecto?

Mente Sana AYAX es una página web sobre salud mental para estudiantes. Tiene
una página de inicio, una de temas (estrés escolar, ansiedad, autoestima y
manejo de emociones), una de salud física con una calculadora de IMC, una de
consejos con un video de respiración y una de ayuda, donde un estudiante puede
registrarse para pedir apoyo. Cuando alguien se registra, la solicitud se
guarda en una base de datos y se envían dos correos: uno para el
administrador y otro de confirmación para el estudiante.

Lo hice con HTML, CSS, JavaScript, PHP y MySQL, y para enviar los correos usé
la librería PHPMailer.
<img src="<img width="1344" height="636" alt="image" src="https://github.com/user-attachments/assets/08d2f56e-a6db-4224-a30d-bd68aa449af5" />
" width="600" alt="Pantalla principal">

## Herramientas que usé

- Visual Studio Code para escribir el código
- MySQL (con MySQL Workbench) para la base de datos
- PHP con un servidor local para probar la página
- Composer para instalar PHPMailer
- Git y GitHub para guardar y subir mis archivos

## Archivos que creé

Dentro de la carpeta de mi proyecto hice estos archivos:

```
MENTE_SANA/
├── index.html
├── Temas.html
├── Salud_Fisica.html
├── Consejos.html
├── Ayuda.php
├── procesar_formulario.php
├── confirmacion.php
├── conexion.php
├── config.local.php
├── calculadora.js
├── estilos.css
├── mente_sana.sql
├── composer.json
├── .htaccess
├── .gitignore
└── imágenes y video de las páginas
```

| Archivo | Qué hace |
| --- | --- |
| index.html | Página de inicio |
| Temas.html | Tarjetas con los temas de salud mental |
| Salud_Fisica.html | Información de salud física y calculadora de IMC |
| Consejos.html | Cuatro consejos y ventana con el video de respiración |
| Ayuda.php | Formulario para pedir ayuda |
| procesar_formulario.php | Valida y guarda la solicitud, y envía los correos |
| confirmacion.php | Mensaje de "Solicitud recibida" |
| conexion.php | Conexión a la base de datos |
| config.local.php | Datos privados de la base de datos y del correo |
| calculadora.js | Cálculo del IMC |
| estilos.css | Diseño de todo el sitio |
| mente_sana.sql | Código para crear la base de datos y la tabla |
| composer.json | Indica que el proyecto usa PHPMailer |
| .htaccess | Protege el archivo con los datos privados |
| .gitignore | Indica qué archivos no se suben a GitHub |

## Paso 1: Crear la base de datos y la tabla

Fecha: miércoles 2 de diciembre de 2026

Abrí **MySQL Workbench**, abrí una pestaña de consultas SQL y ejecuté el
código del archivo `mente_sana.sql`. Con él creé la base de datos
**mente_sana** y la tabla **solicitudes_ayuda**, donde se guarda cada
solicitud que llega del formulario.

```sql
/**
 * Base de datos de Mente Sana AYAX
 *
 * Crea la base de datos "mente_sana" y la tabla "solicitudes_ayuda", donde
 * se guardan las solicitudes que los estudiantes envían desde el formulario
 * de Ayuda.php (las guarda procesar_formulario.php).
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 */

/**
 * Crea la base de datos con codificación utf8mb4, para que se guarden bien
 * los acentos, la ñ y los emojis.
 */
CREATE DATABASE mente_sana
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Selecciona la base de datos que se acaba de crear
USE mente_sana;

/**
 * Crea la tabla "solicitudes_ayuda". Cada fila es una solicitud:
 * - id: número que se asigna solo a cada solicitud (folio).
 * - nombre: nombre del estudiante.
 * - edad: edad del estudiante.
 * - carrera: nombre de la carrera técnica.
 * - correo: correo electrónico del estudiante.
 * - mensaje: mensaje que escribió en el formulario.
 * - consentimiento: 1 si aceptó el uso de sus datos, 0 si no.
 * - creado_en: fecha y hora en que se guardó, se llena sola.
 */
CREATE TABLE solicitudes_ayuda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    edad TINYINT UNSIGNED NOT NULL,
    carrera VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    mensaje VARCHAR(1000) NOT NULL,
    consentimiento TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Muestra el nombre del equipo, el puerto y el usuario con el que se conectó
SELECT @@hostname, @@port, CURRENT_USER();

-- Muestra todas las solicitudes guardadas
select * from solicitudes_ayuda;
```

## Paso 2: Agregar los dos primeros registros

Para probar la tabla, agregué dos registros de ejemplo con este código:

```sql
INSERT INTO solicitudes_ayuda
    (nombre, edad, carrera, correo, mensaje, consentimiento)
VALUES
    ('Ana Pérez', 16, 'Programación', 'ana@example.com',
     'Me siento estresada por los exámenes.', 1),
    ('Luis Gómez', 17, 'Mecatrónica', 'luis@example.com',
     'Quiero hablar con alguien sobre cómo me siento.', 1);
```

Después revisé que se guardaron con:

```sql
SELECT * FROM solicitudes_ayuda;
```

## Paso 3: Instalar PHPMailer

Para enviar correos usé la librería PHPMailer. En `composer.json` está
indicado qué librería necesita el proyecto:

```json
{
    "require": {
        "phpmailer/phpmailer": "^7.2"
    }
}
```

Y la instalé con este comando, ejecutado en la carpeta del proyecto:

```bash
composer install
```

La carpeta `vendor` que se crea no la subí a GitHub, porque se vuelve a crear
con el comando anterior.

## Paso 4: Conectar la página con la base de datos

Creé dos archivos. En `config.local.php` guardé los datos privados: el
usuario y la contraseña de la base de datos, y los datos del correo que envía
los avisos. En este documento puse textos de ejemplo para no mostrar mis datos
reales.

### config.local.php

```php
<?php
/**
 * Configuración local (Mente Sana AYAX)
 *
 * Guarda los datos privados del proyecto: el acceso a la base de datos y el
 * acceso al correo (SMTP) que usa PHPMailer para enviar los avisos.
 *
 * Este archivo no se sube a GitHub (está en .gitignore) y el servidor
 * bloquea su acceso desde el navegador (regla en .htaccess). Los valores de
 * este documento son de ejemplo: cada quien debe escribir los suyos.
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 *
 * @return array Arreglo con los datos de configuración que leen
 *               conexion.php y procesar_formulario.php
 */

return [
    // Datos de la base de datos
    'db_host' => '127.0.0.1',
    'db_name' => 'mente_sana',
    'db_user' => 'tu_usuario_bd',
    'db_pass' => 'tu_password_bd',

    // Correo que recibirá los avisos
    'notify_email' => 'tu_correo@gmail.com',

    // Configuración SMTP
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_user' => 'tu_correo@gmail.com',
    'smtp_pass' => 'tu_contrasena_de_aplicacion',
];
```

### conexion.php

Este archivo lee los datos de `config.local.php` y crea la conexión con la
base de datos:

```php
<?php
/**
 * Conexión a la base de datos (Mente Sana AYAX)
 *
 * Crea la conexión con la base de datos MySQL usando PDO. Los datos de
 * acceso (nombre de la base, usuario y contraseña) no están escritos aquí:
 * se leen del archivo config.local.php para no mostrarlos en el código.
 *
 * Este archivo se incluye con require desde procesar_formulario.php y deja
 * lista la variable $conexion para ejecutar consultas.
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 */

/**
 * Se cargan los datos de configuración del archivo config.local.php.
 * $config es un arreglo con los datos de la base de datos y del correo.
 */
$config = require __DIR__ . '/config.local.php';

/**
 * Se intenta crear la conexión con PDO. $conexion es el objeto de conexión.
 * Las opciones indican que:
 * - Los errores se lancen como excepciones (ERRMODE_EXCEPTION).
 * - Los resultados se devuelvan como arreglos con el nombre de las columnas
 *   (FETCH_ASSOC).
 * - Se usen consultas preparadas reales (EMULATE_PREPARES en false).
 *
 * Si la conexión falla, se guarda el error en el registro del servidor y se
 * muestra un mensaje general al usuario (sin datos técnicos).
 */
try {
    $conexion = new PDO(
        "mysql:host=127.0.0.1;port=3306;dbname={$config['db_name']};"
        . "charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');
}
```

### .htaccess

Con este archivo evité que alguien pueda abrir `config.local.php` desde el
navegador:

```apache
# Configuración del servidor Apache (Mente Sana AYAX)
#
# Protege el sitio con dos reglas. Autora: Liz Yaniri Lopez Martinez
# Versión: 1.0

# Evita que el navegador muestre la lista de archivos de las carpetas
Options -Indexes

# Bloquea el acceso desde el navegador al archivo con los datos privados
<Files "config.local.php">
    Require all denied
</Files>
```

### .gitignore

Con este archivo le indiqué a Git que no suba `config.local.php` (tiene mis
contraseñas) ni la carpeta `vendor`:

```gitignore
# Archivos que Git no debe subir a GitHub (Mente Sana AYAX)
#
# Autora: Liz Yaniri Lopez Martinez
# Versión: 1.0

# Datos privados: contraseñas de la base de datos y del correo
config.local.php

# Librerías de Composer (PHPMailer); se reinstalan con "composer install"
/vendor/
```

## Paso 5: Escribir las páginas

### index.html

Es la página de inicio, con el menú, una explicación de qué es la salud mental
y el botón "Conocer Temas":
<img width="1344" height="636" alt="image" src="https://github.com/user-attachments/assets/4b54cb07-6498-4a58-bce1-03897d2eb200" />


```html
<!DOCTYPE html>
<!--
    Página de inicio (Mente Sana AYAX)

    Es la primera página del sitio. Muestra el encabezado con el menú de
    navegación, una breve explicación de qué es la salud mental con una
    imagen, el botón "Conocer Temas" y el pie de página.

    Usa la hoja de estilos estilos.css.

    @author  Liz Yaniri Lopez Martinez
    @version 1.0
-->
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
                <li><a href="index.html" class="activo">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="test.html">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html">Salud Física</a></li>
                <li><a href="Consejos.html">Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>
            </ul>

        </nav>
    </header>

    <!--
        Contenido principal
        Texto de bienvenida a la izquierda, imagen a la derecha y el botón
        que lleva a la página de Temas.
    -->
    <main>

        <section class="contenido">
            <div class="texto">
                <h1>Cuida tu mente</h1>
                <h3>
                    Bienvenido a Mente Sana Ayax<br>
                    Tu bienestar emocional también importa.
                </h3><br><br>

                <h2>¿Qué es la salud mental?</h2>

                <p>
                    La salud mental es un estado de bienestar en el que una
                    persona puede hacer frente a las demandas de la vida diaria,
                    trabajar de manera productiva y contribuir a su comunidad.
                    Implica el equilibrio emocional, la capacidad de manejar
                    el estrés, mantener relaciones saludables y tomar
                    decisiones informadas.
                </p>
            </div>

            <img src="imagen_principal.png" alt="Imagen de salud mental">
        </section>

        <div class="contenedor-boton">
            <button
                class="boton"
                onclick="window.location.href='Temas.html'">
                Conocer Temas
            </button><br><br>
        </div>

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

</body>
</html>
```

### Temas.html

Muestra las tarjetas con los cuatro temas y un botón "Leer más" en cada una:
<img width="1342" height="635" alt="image" src="https://github.com/user-attachments/assets/61ffa8e0-f568-4e79-993f-bbb092ca692a" />


### Salud_Fisica.html

Tiene la información de salud física y los campos de la calculadora de IMC:
<img width="1320" height="627" alt="image" src="https://github.com/user-attachments/assets/269642bd-526b-49f8-85bc-1cac0e1a878b" />

```html
<!DOCTYPE html>
<!--
    Página de Salud Física (Mente Sana AYAX)

    Tiene dos columnas. A la izquierda hay información y recomendaciones
    básicas para cuidar el cuerpo. A la derecha está la calculadora del
    Índice de Masa Corporal (IMC): el usuario escribe su peso y su estatura,
    presiona "Calcular IMC" y el resultado aparece en la misma página.

    El cálculo lo hace el archivo calculadora.js y los estilos están en
    estilos.css.

    @author  Liz Yaniri Lopez Martinez
    @version 1.0
-->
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
                <li>
                    <a href="Salud_Fisica.html" class="activo">Salud Física</a>
                </li>
                <li><a href="Consejos.html" >Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>
            </ul>

        </nav>
    </header>

    <main>
        <section class="informacion-fisica">

            <!--
                Columna izquierda
                Título de la página, información, recomendaciones básicas y
                el mensaje de "Pequeños hábitos, grandes cambios".
            -->
            <div class="contenido-izquierdo">

                <div class="encabezado-fisica">
                    <h1>Salud Física</h1>

                    <h3>Tu cuerpo también necesita cuidado.</h3>

                    <p>
                        Estar bien con tu físico es estar bien con tu mente.
                        Cuídalo.
                        Aquí puedes encontrar información útil y calcular
                        tu IMC.
                    </p>
                </div>

                <div class="informacion-encabezado">
                    <h1>ⓘ Información</h1>
                </div>

                <div class="informacion-fisica-abajo">

                    <div class="contenedor-imagen-fisica">
                        <img
                            src="salud_fisica.png"
                            alt="Imagen principal de Salud Física"
                            class="img-principal-fisica">
                    </div>

                    <div class="informacion-fisica-texto">
                        <h2> ¿Por qué es importante?</h2>

                        <p>
                            Mantener una buena salud te da más energía,
                            mejora tu concentración y te ayuda rendir mejor
                            en la escuela.
                        </p>
                        <br>

                        <h2>Recomendaciones Básicas</h2>

                        <h4>✓ </h4><h3>Lleva alimentación balanceada.</h3>
                        <br><h4>✓ </h4><h3>Has ejercicio regularmente.</h3><br>
                        <h4>✓ </h4><h3>Duerme al menos 8 horas.</h3><br>
                        <h4>✓ </h4><h3>Mantente hidratado.</h3><br>
                        <h4>✓ </h4><h3>Evita el alcohol y el tabaco.</h3>

                        <div class="pequenos-habitos">
                            <div class="manzana-imagen">
                                <img
                                    class="img-peso"
                                    src="imagen-manzana.png"
                                    alt="Imagen del peso">
                            </div>

                            <div class="fila-peso">
                                <strong>
                                    ¡Pequeños hábitos, grandes cambios!
                                </strong>
                                <p>
                                    Tu salud física también es parte de tu
                                    bienestar.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

            <!--
                Columna derecha
                Calculadora de IMC: campos de peso y estatura, botón para
                calcular, resultado y tabla con los rangos del IMC.
            -->
            <div class="columna-derecha">

                <div class="calculadora-imc-titulo">
                    <h1>▦ Calculadora de IMC</h1>
                </div>

                <div class="calculadora-imc">

                    <h3>
                        El Índice de Masa Corporal (IMC)
                        te ayuda a saber si tu peso está
                        en un rango saludable según tu estatura.
                    </h3>

                    <!-- Campo del peso en kilogramos -->
                    <div class="peso">
                        <div class="peso-imagen">
                            <img
                                class="img-peso"
                                src="imagen-peso.png"
                                alt="Imagen del peso">
                        </div>

                        <div class="fila-peso">
                            <label for="peso">Peso (kg)</label><br>
                            <input
                                type="number"
                                id="peso"
                                name="Peso"
                                min="0"
                                step="0.1"
                                max="150"
                                placeholder="Ej. 65"
                                required> <br>
                        </div>
                    </div>

                    <!-- Campo de la estatura en metros -->
                    <div class="estatura">
                        <div class="peso-imagen">
                            <img
                                class="img-peso"
                                src="estatura-imagen.png"
                                alt="Imagen del peso">
                        </div>

                        <div class="fila-peso">
                            <label for="estatura">Estatura (m)</label><br>
                            <input
                                type="number"
                                id="estatura"
                                name="Estatura"
                                min="0"
                                step="0.01"
                                max="2.10"
                                placeholder="Ej. 1.70"
                                required> <br>
                        </div>
                    </div>

                    <!--
                        Botón corregido llamando a la función y carga
                        externa del script
                    -->
                    <button
                        class="btn-calcular-imc"
                        onclick="calculaIMC()">
                        Calcular IMC
                    </button>
                    <script src="calculadora.js"></script>

                    <!-- Resultado del cálculo (lo escribe calculadora.js) -->
                    <div class="imc-resultado">

                        <div class="peso-imagen">
                            <img
                                class="img-peso"
                                src="imc-resultado-imagen.png"
                                alt="Imagen del resultado">
                        </div>

                        <div class="fila-peso">
                            <p id="resultado-texto">
                                Tu resultado aparecerá aquí
                            </p>
                        </div>

                    </div>

                    <br>

                    <!-- Imagen con los rangos de las categorías del IMC -->
                    <div class="rangos">
                        <label>Rangos de IMC</label>
                    </div>
                    <div class="contenedor-rangos-imagen">
                        <img
                            src="Leyenda de categorías del IMC.png"
                            alt="Rangos IMC"
                            class="rangos-img">
                    </div>
                </div>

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
</body>
</html>
```
<img width="787" height="620" alt="image" src="https://github.com/user-attachments/assets/9d50ecc0-8dcc-476f-89ec-9164931b44c3" />

### calculadora.js

Calcula el IMC con el peso y la estatura, muestra la categoría y un consejo:
<img width="1324" height="624" alt="image" src="https://github.com/user-attachments/assets/c5bd9ef9-5068-45f5-9519-6a24ed2fee97" />

```javascript
/**
 * Calculadora de IMC (Mente Sana AYAX)
 *
 * Calcula el Índice de Masa Corporal (IMC) con el peso y la estatura que el
 * usuario escribe en la página Salud_Fisica.html. Muestra el resultado y la
 * categoría en la página, cambia la clase del resultado para que tenga el
 * color de su categoría y abre una ventana con un consejo de salud.
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 */

/**
 * Calcula el IMC y lo muestra en la página.
 *
 * Lee el peso (en kilogramos) y la estatura (en metros) de los campos "peso"
 * y "estatura". Si alguno no es un número válido o es menor o igual a cero,
 * muestra un aviso y termina. Si son válidos, calcula el IMC con la fórmula
 * peso / (estatura * estatura) y lo clasifica así:
 * - Menor de 18.5: Bajo peso (clase "bajo-peso")
 * - De 18.5 a 24.9: Peso saludable (clase "peso-saludable")
 * - De 25 a 29.9: Sobrepeso (clase "sobrepeso")
 * - De 30 en adelante: Obesidad (clase "obesidad")
 *
 * peso y estatura guardan los números escritos por el usuario,
 * contenedorResultado es el texto donde se muestra el resultado, imc es el
 * valor calculado, clasificacion es el nombre de la categoría y consejo es
 * el mensaje que se muestra en la ventana emergente.
 *
 * @return void No devuelve ningún valor
 */
function calculaIMC() {

    const peso = parseFloat(document.getElementById('peso').value);
    const estatura = parseFloat(document.getElementById('estatura').value);
    const contenedorResultado = document.getElementById('resultado-texto');

    // Si los datos no son válidos, se avisa al usuario y no se calcula nada
    if (isNaN(peso) || isNaN(estatura) || peso <= 0 || estatura <= 0) {
        contenedorResultado.innerHTML =
            "Por favor, ingresa un peso y una estatura válidos.";
        contenedorResultado.className = "";
        return;
    }

    const imc = peso / (estatura * estatura);

    let clasificacion = "";
    let consejo = "";

    // Se elige la categoría, el consejo y la clase de color según el IMC
    if (imc < 18.5) {

        clasificacion = "Bajo peso";
        consejo =
            "¡Come bien y cuida de ti! Procura tener una alimentación " +
            "completa y suficiente para que tu cuerpo tenga la energía " +
            "que necesita.";
        contenedorResultado.className = "bajo-peso";

    } else if (imc < 25) {

        clasificacion = "Peso saludable";
        consejo =
            "¡Vas muy bien! Sigue comiendo variado, mantente activo y " +
            "descansa lo suficiente.";
        contenedorResultado.className = "peso-saludable";

    } else if (imc < 30) {

        clasificacion = "Sobrepeso";
        consejo =
            "¡Cuida tu salud! Procura comer de forma equilibrada, " +
            "moderar los alimentos con mucha azúcar y mantenerte activo.";
        contenedorResultado.className = "sobrepeso";

    } else {

        clasificacion = "Obesidad";
        consejo =
            "Tu salud es importante. Intenta mantener hábitos saludables " +
            "y busca orientación de un profesional de salud que pueda " +
            "ayudarte.";
        contenedorResultado.className = "obesidad";
    }

    // Se muestra el IMC con un decimal y su categoría
    contenedorResultado.innerHTML = `
        Tu IMC es: <strong>${imc.toFixed(1)}</strong><br>
        Categoría: <strong>${clasificacion}</strong>
    `;

    // Ventana emergente con consejo
    alert("Consejo de salud\n\n" + consejo);
}
```
<img width="1336" height="601" alt="image" src="https://github.com/user-attachments/assets/f20a87b8-eb4b-448f-8eaf-850e96e799b6" />


### Consejos.html

Muestra los cuatro consejos. Su botón "Realizar actividad" abre una ventana
con un video, y el JavaScript que la abre y la cierra está al final del mismo
archivo:

```html
<!DOCTYPE html>
<!--
    Página de Consejos (Mente Sana AYAX)

    Muestra cuatro consejos para sentirse mejor (organizar el tiempo,
    descansar, respirar y hablar con alguien de confianza), cada uno con su
    número y su imagen. El botón "Realizar actividad" abre una ventana
    emergente con un video de respiración.

    Las funciones de JavaScript que abren y cierran el video están al final
    de este mismo archivo. Los estilos están en estilos.css.

    @author  Liz Yaniri Lopez Martinez
    @version 1.0
-->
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
                <li><a href="Consejos.html" class="activo">Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>
            </ul>

        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main>

        <section class="contenido">

            <div class="texto">

                <h1>Consejos para sentirte mejor</h1>

                <h3>
                    Pequeños hábitos pueden hacer una gran diferencia
                </h3>

                <br><br>

                <!-- CONSEJO 1 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero1.png"
                        alt="Número 1">

                    <div class="texto-recomendacion">
                        <h5>Organiza tu tiempo</h5>
                        <p>
                            Prioriza tus tareas y establece horarios de estudio.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="calendario.png"
                        alt="Calendario">

                </div>

                <br>

                <!-- CONSEJO 2 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero2.png"
                        alt="Número 2">

                    <div class="texto-recomendacion">
                        <h5>Descansa lo suficiente</h5>
                        <p>
                            Dormir bien mejora tu concentración y estado de
                            ánimo.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="cama.png"
                        alt="Cama">

                </div>

                <br>

                <!-- CONSEJO 3 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero3.png"
                        alt="Número 3">

                    <div class="texto-recomendacion">
                        <h5>Practica la respiración</h5>
                        <p>
                            Tómate unos minutos para respirar profundo y
                            relajarte.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="pulmones.png"
                        alt="Pulmones">

                </div>

                <br>

                <!-- CONSEJO 4 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero4.png"
                        alt="Número 4">

                    <div class="texto-recomendacion">
                        <h5>Habla con alguien de confianza</h5>
                        <p>
                            Compartir lo que sientes también te ayuda.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="people.png"
                        alt="Personas conversando">

                </div>

            </div>

        </section>

        <!-- BOTÓN PARA ABRIR EL VIDEO -->
        <div class="ContenedorBoton">

            <button
                class="Boton_consejos"
                onclick="abrirVideo()">

                Realizar actividad

            </button>

        </div>

    </main>

    <!-- VENTANA EMERGENTE DEL VIDEO -->
    <div
        id="ventanaVideo"
        class="modal-video"
        onclick="cerrarAlHacerClickFuera(event)">

        <div class="contenido-video">

            <!-- Botón para cerrar -->
            <button
                class="cerrar-video"
                onclick="cerrarVideo()"
                aria-label="Cerrar ventana">

                &times;

            </button>

            <h2>Actividad de relajación</h2>

            <p>
                Tómate unos minutos para relajarte
                y cuidar tu salud mental.
            </p>

            <!-- VIDEO LOCAL -->
            <div class="contenedor-video">

                <video
                    id="videoActividad"
                    controls
                    playsinline
                    preload="metadata">

                    <source
                        src="Video-Respiracion.mp4"
                        type="video/mp4">

                    Tu navegador no puede reproducir este video.

                </video>

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script>

        /**
         * Abre la ventana emergente y reproduce el video desde el inicio.
         * ventana es el contenedor de la ventana y video es el elemento de
         * video. Si el navegador no deja reproducir, se muestra el error en
         * la consola.
         *
         * @return void No devuelve ningún valor
         */
        // Abrir la ventana y reproducir el video
        function abrirVideo() {

            const ventana = document.getElementById("ventanaVideo");
            const video = document.getElementById("videoActividad");

            ventana.style.display = "flex";

            video.currentTime = 0;

            video.play().catch(function(error) {
                console.log("No se pudo reproducir el video:", error);
            });

        }

        /**
         * Cierra la ventana emergente, detiene el video y lo regresa al
         * inicio. ventana es el contenedor de la ventana y video es el
         * elemento de video.
         *
         * @return void No devuelve ningún valor
         */
        // Cerrar la ventana y detener el video
        function cerrarVideo() {

            const ventana = document.getElementById("ventanaVideo");
            const video = document.getElementById("videoActividad");

            ventana.style.display = "none";

            video.pause();

            video.currentTime = 0;

        }

        /**
         * Cierra la ventana solo si el usuario hizo clic en el fondo
         * oscuro y no dentro del contenido de la ventana.
         *
         * @param {Event} event Evento de clic sobre la ventana
         * @return void No devuelve ningún valor
         */
        // Cerrar al hacer clic fuera de la ventana
        function cerrarAlHacerClickFuera(event) {

            if (event.target.id === "ventanaVideo") {
                cerrarVideo();
            }

        }

        /**
         * Cierra la ventana cuando el usuario presiona la tecla Escape.
         *
         * @param {KeyboardEvent} event Evento de teclado
         * @return void No devuelve ningún valor
         */
        // Cerrar con la tecla Escape
        document.addEventListener("keydown", function(event) {

            if (event.key === "Escape") {
                cerrarVideo();
            }

        });

    </script>

</body>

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
</html>
```

### Ayuda.php

Es la página con el formulario para pedir ayuda. Genera un código de seguridad
(token CSRF) que viaja con el formulario:


### procesar_formulario.php

Recibe los datos del formulario, los valida, los guarda en la tabla y envía los
dos correos con PHPMailer:


### confirmacion.php

Es la página que se muestra cuando la solicitud se guardó bien:




### estilos.css

Es la hoja de estilos que le da formato a todas las páginas, incluyendo los
ajustes para tabletas y celulares:


## Paso 6: Probar que todo funciona

1. Abrí la página de inicio y recorrí todas las páginas con el menú.
2. En Salud Física escribí un peso y una estatura, presioné **Calcular IMC** y
   revisé el resultado y el consejo.
3. En Consejos presioné **Realizar actividad** y comprobé que el video se abre
   y se cierra.
4. En Ayuda llené el formulario y presioné **Registrarse**.
5. Revisé que apareciera la página "Solicitud recibida", que llegaran los dos
   correos y que la solicitud estuviera en la tabla con
   `SELECT * FROM solicitudes_ayuda;`.

## Paso 7: Subir los archivos a GitHub

Subí mis archivos a GitHub uno por uno. Cada uno lleva el comentario
"Primera subida de archivos".

Primero preparé el repositorio:

```bash
git init
```

```bash
git branch -M main
```

```bash
git remote add origin https://github.com/TU_USUARIO/TU_REPOSITORIO.git
```

```bash
git status
```

Después agregué cada archivo con su commit. No agregué `config.local.php` ni
`vendor` porque están en `.gitignore`.

```bash
git add .gitignore
git commit -m "Primera subida de archivos - .gitignore"
```

```bash
git add .htaccess
git commit -m "Primera subida de archivos - .htaccess"
```

```bash
git add composer.json
git commit -m "Primera subida de archivos - composer.json"
```

```bash
git add composer.lock
git commit -m "Primera subida de archivos - composer.lock"
```

```bash
git add conexion.php
git commit -m "Primera subida de archivos - conexion.php"
```

```bash
git add mente_sana.sql
git commit -m "Primera subida de archivos - mente_sana.sql"
```

```bash
git add index.html
git commit -m "Primera subida de archivos - index.html"
```

```bash
git add Temas.html
git commit -m "Primera subida de archivos - Temas.html"
```

```bash
git add Salud_Fisica.html
git commit -m "Primera subida de archivos - Salud_Fisica.html"
```

```bash
git add calculadora.js
git commit -m "Primera subida de archivos - calculadora.js"
```

```bash
git add Consejos.html
git commit -m "Primera subida de archivos - Consejos.html"
```

```bash
git add Ayuda.php
git commit -m "Primera subida de archivos - Ayuda.php"
```

```bash
git add procesar_formulario.php
git commit -m "Primera subida de archivos - procesar_formulario.php"
```

```bash
git add confirmacion.php
git commit -m "Primera subida de archivos - confirmacion.php"
```

```bash
git add estilos.css
git commit -m "Primera subida de archivos - estilos.css"
```

```bash
git add README.md
git commit -m "Primera subida de archivos - README.md"
```

Por último agregué las imágenes y el video de las páginas:

```bash
git add *.png *.jpg *.mp4
git commit -m "Primera subida de archivos - imágenes y video"
```

Revisé que no quedara nada pendiente y subí todo:

```bash
git status
```

```bash
git push -u origin main
```

## Lo que aprendí

Con este proyecto aprendí a guardar datos de un formulario en una base de
datos con PHP, a proteger los datos privados y el formulario, a enviar correos
automáticos con PHPMailer y a usar Git para subir mi trabajo paso a paso.
