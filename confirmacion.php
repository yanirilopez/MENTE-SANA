<?php
/**
 * Página de confirmación (Mente Sana AYAX)
 *
 * Se muestra después de que procesar_formulario.php guarda la solicitud de
 * ayuda. Avisa al usuario que su registro se guardó y, si el correo de
 * aviso no se pudo enviar, también se lo indica.
 *
 * Solo se puede ver si el formulario se envió correctamente. Si alguien
 * entra directo a esta página, se le regresa a Ayuda.php.
 *
 *
 * @author  Liz Yaniri Lopez Martinez
 * @version 1.0
 *
 * @param bool $_SESSION['form_ok'] Marca de que el formulario se envió bien
 * @param bool $_SESSION['mail_ok'] Indica si el correo de aviso se envió
 * @return void Muestra la página de confirmación; no devuelve ningún valor
 */

session_start();

/**
 * Si no existe la marca "form_ok" en la sesión, el formulario no se envió
 * y se redirige a Ayuda.php.
 */
if (empty($_SESSION['form_ok'])) {
    header('Location: Ayuda.php');
    exit;
}

/**
 * Se borra la marca "form_ok" para que la confirmación solo se vea una vez.
 * La marca "mail_ok" se lee y después también se borra de la sesión.
 *
 * @param bool $mailOk (camelCase) true si el correo de aviso se envió,
 *        false si no
 */
unset($_SESSION['form_ok']);
$mailOk = $_SESSION['mail_ok'] ?? false;
unset($_SESSION['mail_ok']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud recibida - Mente Sana AYAX</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <main
        style="max-width:700px; margin:60px auto; padding:25px;
        text-align:center;">

        <h1>¡Solicitud recibida!</h1>

        <p>
            Gracias por comunicarte con Mente Sana AYAX.
            Tu registro se guardó correctamente.
        </p>

        <!-- Aviso que solo aparece si el correo no se pudo enviar -->
        <?php if (!$mailOk): ?>
            <p>
                El registro se guardó, pero no se pudo enviar
                la notificación por correo.
            </p>
        <?php endif; ?>

        <a href="index.html"
           style="display:inline-block; background:#00b881;
           color:white; padding:13px 25px; text-decoration:none;
           border-radius:6px;">
            Volver al inicio
        </a>

    </main>

</body>
</html>
