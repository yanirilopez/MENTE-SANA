
<?php
session_start();

if (empty($_SESSION['form_ok'])) {
    header('Location: Ayuda.php');
    exit;
}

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

    <main style="max-width:700px; margin:60px auto; padding:25px; text-align:center;">

        <h1>¡Solicitud recibida!</h1>

        <p>
            Gracias por comunicarte con Mente Sana AYAX.
            Tu registro se guardó correctamente.
        </p>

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
