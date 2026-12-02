CREATE DATABASE mente_sana
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE mente_sana;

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

SELECT @@hostname, @@port, CURRENT_USER();

select * from solicitudes_ayuda;