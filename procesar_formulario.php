
<?php
session_start();

// Evitar acceso directo
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Ayuda.php');
    exit;
}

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

// Carreras permitidas
$carreras = [
    'Po' => 'Programación',
    'Dgd' => 'Diseño Gráfico Digital',
    'Do' => 'Desarrollo Organizacional',
    'Ec' => 'Electrónica',
    'Mc' => 'Mecatrónica',
    'Smec' => 'Soporte y Gestión de Tecnologías de la Información'
];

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

try {
    // Conectar a la base de datos
    require __DIR__ . '/conexion.php';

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

    // Cargar PHPMailer y configuración
    require __DIR__ . '/vendor/autoload.php';
    $config = require __DIR__ . '/config.local.php';

    // Estados de envío
    $correoEnviado = false;
    $respuestaEnviada = false;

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
            <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;'>
                <h2 style='color:#2878A8;'>Nueva solicitud recibida</h2>

                <p><strong>Folio:</strong> {$idSolicitud}</p>
                <p><strong>Nombre:</strong> {$nombreSeguro}</p>
                <p><strong>Edad:</strong> {$edad}</p>
                <p><strong>Carrera:</strong> {$carreraSegura}</p>
                <p><strong>Correo:</strong> {$correoSeguro}</p>

                <hr>

                <h3>Mensaje del estudiante:</h3>

                <div style='background:#f3f6f8;padding:15px;border-radius:8px;'>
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
            <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:20px;'>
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

                <div style='background:#f1f7fb;padding:15px;border-radius:8px;'>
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
    "Enhorabuena, hemos recibido correctamente tu proyectada en Mente Sana AYAX.\n" .
    "Nuestro equipo revisará tu mensaje y se pondrá en contacto contigo para dar seguimiento.\n\n" .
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
