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
 *
 * @param string $config['db_name'] Nombre de la base de datos
 * @param string $config['db_user'] Usuario de la base de datos
 * @param string $config['db_pass'] Contraseña de la base de datos
 * @return PDO Deja lista la variable $conexion con la conexión abierta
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
