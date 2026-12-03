<?php
/**
 * Procesar formulario de ayuda (Mente Sana AYAX)
 *
 * Recibe por POST los datos del formulario de Ayuda.php y hace lo siguiente:
 * 1. Revisa que la petición sea POST y que el token CSRF sea válido.
 * 2. Limpia y valida los datos (nombre, edad, carrera, correo, mensaje y
 *    consentimiento).
 * 3. Guarda la solicitud en la tabla "solicitudes_ayuda".
 * 4. Envía un correo al administrador con los datos de la solicitud.
 * 5. Envía un correo automático al estudiante confirmando que se recibió.
 * 6. Guarda los resultados en la sesión y redirige a confirmacion.php.
 *
 * Los correos se envían con PHPMailer, usando los datos de config.local.php.
 *
 * Nombres: las variables de más de una palabra van en camelCase (primera
 * palabra en minúscula y las siguientes con mayúscula inicial), por
 * ejemplo $idSolicitud, $correoEnviado y $mailUsuario.
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 *
 * @param string $_POST['csrf_token']     Token de seguridad del formulario
 * @param string $_POST['nombre']         Nombre del estudiante
 * @param int    $_POST['edad']           Edad (de 14 a 20 años)
 * @param string $_POST['carrera']        Clave de la carrera técnica
 * @param string $_POST['correo']         Correo electrónico del estudiante
 * @param string $_POST['mensaje']        Mensaje de la solicitud
 * @param string $_POST['consentimiento'] Aceptación del uso de los datos
 * @return void Redirige a confirmacion.php; no devuelve ningún valor
 */

session_start();

/**
 * Evita el acceso directo. Si la página no se abrió con el método POST (por
 * ejemplo, escribiendo la dirección en el navegador), se redirige a
 * Ayuda.php.
 */
// Evitar acceso directo
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Ayuda.php');
    exit;
}

/**
 * Verifica el token CSRF. Se compara el token guardado en la sesión con el
 * que llegó en el formulario usando hash_equals. Si no existe o no coinciden,
 * se detiene el programa con el error 403.
 */
// Verificar token CSRF
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )
) {
    http_response_code(403);
    exit('Solicitud no válida. Regresa al formulario.');
}

/**
 * Obtiene los datos del formulario y los limpia (trim quita los espacios
 * de los lados y strip_tags quita las etiquetas HTML).
 *
 * @param string $nombre Nombre del estudiante
 * @param int|false $edad Edad como número entero
 * @param string $carrera Clave de la carrera elegida
 * @param string $correo Correo electrónico del estudiante
 * @param string $mensaje Mensaje sin etiquetas HTML
 * @param bool $consentimiento true si el usuario marcó la casilla
 */
// Obtener datos
$nombre = trim($_POST['nombre'] ?? '');
$edad = filter_var(
    $_POST['edad'] ?? null,
    FILTER_VALIDATE_INT
);
$carrera = $_POST['carrera'] ?? '';
$correo = trim($_POST['correo'] ?? '');
$mensaje = trim(strip_tags($_POST['mensaje'] ?? ''));
$consentimiento = isset($_POST['consentimiento']);

/**
 * Lista de carreras permitidas.
 *
 * @param array $carreras Relaciona la clave que llega del formulario con
 *        el nombre completo de la carrera
 */
// Carreras permitidas
$carreras = [
    'Po' => 'Programación',
    'Dgd' => 'Diseño Gráfico Digital',
    'Do' => 'Desarrollo Organizacional',
    'Ec' => 'Electrónica',
    'Mc' => 'Mecatrónica',
    'Smec' => 'Soporte y Gestión de Tecnologías de la Información'
];

/**
 * Valida la información. Si algún dato está vacío, es muy largo, está fuera
 * de rango o no es válido (nombre, edad de 14 a 20, carrera de la lista,
 * correo válido, mensaje de máximo 1000 caracteres y consentimiento), se
 * detiene el programa con el error 400.
 */
// Validar información
if (
    $nombre === '' ||
    mb_strlen($nombre) > 100 ||
    $edad === false ||
    $edad < 14 ||
    $edad > 20 ||
    !isset($carreras[$carrera]) ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    strlen($correo) > 150 ||
    $mensaje === '' ||
    mb_strlen($mensaje) > 1000 ||
    !$consentimiento
) {
    http_response_code(400);
    exit('Verifica los datos del formulario e inténtalo nuevamente.');
}

/**
 * Bloque principal. Si ocurre cualquier error dentro del try (base de
 * datos, correo, etc.), se guarda en el registro del servidor y se muestra
 * un mensaje general con el error 500.
 */
try {

    /**
     * Conecta a la base de datos con conexion.php, que deja lista la
     * variable $conexion.
     */
    // Conectar a la base de datos
    require __DIR__ . '/conexion.php';

    /**
     * Guarda la solicitud con una consulta preparada, que evita las
     * inyecciones SQL.
     *
     * @param string $sql Consulta INSERT que guarda la solicitud
     * @param PDOStatement $stmt Consulta preparada
     * @param string $idSolicitud (camelCase) Número (folio) que la base de
     *        datos le asignó a la solicitud
     */
    // Guardar solicitud
    $sql = "INSERT INTO solicitudes_ayuda
            (nombre, edad, carrera, correo, mensaje, consentimiento)
            VALUES
            (:nombre, :edad, :carrera, :correo, :mensaje, :consentimiento)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':nombre' => $nombre,
        ':edad' => $edad,
        ':carrera' => $carreras[$carrera],
        ':correo' => $correo,
        ':mensaje' => $mensaje,
        ':consentimiento' => 1
    ]);

    $idSolicitud = $conexion->lastInsertId();

    /**
     * Carga PHPMailer y la configuración de correo.
     *
     * @param array $config Arreglo de config.local.php
     * @param bool $correoEnviado (camelCase) true si el aviso al
     *        administrador se envió
     * @param bool $respuestaEnviada (camelCase) true si la confirmación al
     *        estudiante se envió
     */
    // Cargar PHPMailer y configuración
    require __DIR__ . '/vendor/autoload.php';
    $config = require __DIR__ . '/config.local.php';

    // Estados de envío
    $correoEnviado = false;
    $respuestaEnviada = false;

    /**
     * Prepara los datos para el correo en HTML. htmlspecialchars convierte
     * los símbolos especiales para que nadie pueda meter código en el
     * correo, y nl2br convierte los saltos de línea del mensaje en <br>.
     *
     * @param string $nombreSeguro (camelCase) Nombre ya convertido
     * @param string $correoSeguro (camelCase) Correo ya convertido
     * @param string $carreraSegura (camelCase) Carrera ya convertida
     * @param string $mensajeSeguro (camelCase) Mensaje ya convertido, con
     *        saltos de línea en <br>
     */
    // Preparar datos seguros para el correo administrativo
    $nombreSeguro = htmlspecialchars(
        $nombre,
        ENT_QUOTES,
        'UTF-8'
    );

    $correoSeguro = htmlspecialchars(
        $correo,
        ENT_QUOTES,
        'UTF-8'
    );

    $carreraSegura = htmlspecialchars(
        $carreras[$carrera],
        ENT_QUOTES,
        'UTF-8'
    );

    $mensajeSeguro = nl2br(
        htmlspecialchars(
            $mensaje,
            ENT_QUOTES,
            'UTF-8'
        )
    );

    // ==========================================
    // 1. CORREO PARA EL ADMINISTRADOR
    // ==========================================

    /**
     * Envía al administrador un correo con los datos de la solicitud. Se
     * configura el servidor SMTP, el usuario y la contraseña de
     * config.local.php, el remitente, el destinatario, el asunto y el
     * cuerpo (en HTML y en texto simple). Si falla, se guarda el error y
     * el programa continúa.
     *
     * @param PHPMailer $mail Objeto de PHPMailer del correo al
     *        administrador
     */
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $config['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_user'];
        $mail->Password = $config['smtp_pass'];
        $mail->SMTPSecure =
            \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $config['smtp_port'];
        $mail->CharSet = 'UTF-8';

        $mail->setFrom(
            $config['smtp_user'],
            'Mente Sana AYAX'
        );

        $mail->addAddress($config['notify_email']);

        $mail->isHTML(true);
        $mail->Subject = 'Nueva solicitud de ayuda - Mente Sana AYAX';

        $mail->Body = "
            <div
                style='font-family:Arial,sans-serif;max-width:600px;
                margin:auto;'>
                <h2 style='color:#2878A8;'>Nueva solicitud recibida</h2>

                <p><strong>Folio:</strong> {$idSolicitud}</p>
                <p><strong>Nombre:</strong> {$nombreSeguro}</p>
                <p><strong>Edad:</strong> {$edad}</p>
                <p><strong>Carrera:</strong> {$carreraSegura}</p>
                <p><strong>Correo:</strong> {$correoSeguro}</p>

                <hr>

                <h3>Mensaje del estudiante:</h3>

                <div
                    style='background:#f3f6f8;padding:15px;
                    border-radius:8px;'>
                    {$mensajeSeguro}
                </div>

                <p style='color:#777;font-size:12px;'>
                    Este correo contiene información personal.
                    Mantén su acceso restringido.
                </p>
            </div>
        ";

        $mail->AltBody =
            "Nueva solicitud #{$idSolicitud}\n" .
            "Nombre: {$nombre}\n" .
            "Edad: {$edad}\n" .
            "Carrera: {$carreras[$carrera]}\n" .
            "Correo: {$correo}\n\n" .
            "Mensaje:\n{$mensaje}";

        $mail->send();
        $correoEnviado = true;

    } catch (Throwable $e) {
        error_log(
            'Error al enviar correo administrativo: ' .
            $e->getMessage()
        );
    }

    // ==========================================
    // 2. CORREO AUTOMÁTICO AL ESTUDIANTE
    // ==========================================

    /**
     * Envía al estudiante un correo automático confirmando que su solicitud
     * se recibió, con su folio. Si falla, se guarda el error y el programa
     * continúa.
     *
     * @param PHPMailer $mailUsuario (camelCase) Objeto de PHPMailer del
     *        correo al estudiante
     */
    try {
        $mailUsuario = new \PHPMailer\PHPMailer\PHPMailer(true);

        $mailUsuario->isSMTP();
        $mailUsuario->Host = $config['smtp_host'];
        $mailUsuario->SMTPAuth = true;
        $mailUsuario->Username = $config['smtp_user'];
        $mailUsuario->Password = $config['smtp_pass'];
        $mailUsuario->SMTPSecure =
            \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mailUsuario->Port = $config['smtp_port'];
        $mailUsuario->CharSet = 'UTF-8';

        $mailUsuario->setFrom(
            $config['smtp_user'],
            'Mente Sana AYAX'
        );

        $mailUsuario->addAddress($correo, $nombre);

        $mailUsuario->isHTML(true);

        $mailUsuario->Subject =
            '¡Enhorabuena, hemos recibido tu proyectada! - Mente Sana AYAX';

        $mailUsuario->Body = "
            <div
                style='font-family:Arial,sans-serif;max-width:600px;
                margin:auto;padding:20px;'>
                <h2 style='color:#2878A8;'>
                    ¡Hola, {$nombreSeguro}!
                </h2>

                <p>
                    ¡Hemos recibido correctamente tu proyectada!
                    en <strong>Mente Sana AYAX</strong>.
                </p>

                <p>
                    Nuestro equipo revisará tu mensaje y se pondrá
                    en contacto contigo para dar seguimiento.
                </p>

                <div
                    style='background:#f1f7fb;padding:15px;
                    border-radius:8px;'>
                    <strong>Tu folio de solicitud:</strong>
                    #{$idSolicitud}
                </div>

                <p>
                    Gracias por confiar en nosotros.
                    Recuerda que no estás solo y que pedir apoyo
                    es un paso importante.
                </p>

                <p style='color:#2878A8;'>
                    <strong>Equipo de Mente Sana AYAX</strong>
                </p>
            </div>
        ";

        $mailUsuario->AltBody =
            "Hola, {$nombre}.\n\n" .
            "Enhorabuena, hemos recibido correctamente tu proyectada en " .
            "Mente Sana AYAX.\n" .
            "Nuestro equipo revisará tu mensaje y se pondrá en contacto " .
            "contigo para dar seguimiento.\n\n" .
            "Tu folio de solicitud: #{$idSolicitud}\n\n" .
            "Gracias por confiar en nosotros.\n" .
            "Equipo de Mente Sana AYAX.";

        $mailUsuario->send();
        $respuestaEnviada = true;

    } catch (Throwable $e) {
        error_log(
            'Error al enviar confirmación al estudiante: ' .
            $e->getMessage()
        );
    }

    // ==========================================
    // 3. GUARDAR RESULTADOS Y REDIRIGIR
    // ==========================================

    /**
     * Guarda en la sesión los resultados que usa confirmacion.php: que el
     * formulario se envió bien, si cada correo se envió y el folio de la
     * solicitud. Después borra el token CSRF para que no se pueda reutilizar
     * y redirige a confirmacion.php.
     */
    $_SESSION['form_ok'] = true;
    $_SESSION['mail_ok'] = $correoEnviado;
    $_SESSION['respuesta_enviada'] = $respuestaEnviada;
    $_SESSION['folio'] = $idSolicitud;

    // Evitar reutilizar el token
    unset($_SESSION['csrf_token']);

    header('Location: confirmacion.php');
    exit;

} catch (Throwable $e) {
    error_log(
        'Error al procesar solicitud: ' .
        $e->getMessage()
    );

    http_response_code(500);
    exit('No pudimos procesar tu solicitud. Inténtalo más tarde.');
}
