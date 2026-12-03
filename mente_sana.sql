/**
 * Base de datos de Mente Sana AYAX
 *
 * Crea la base de datos "mente_sana" y la tabla "solicitudes_ayuda", donde
 * se guardan las solicitudes que los estudiantes envían desde el formulario
 * de Ayuda.php (las guarda procesar_formulario.php).
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 *
 * @param Ninguno, este archivo no recibe datos
 * @return Ninguno, crea la base de datos y la tabla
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
