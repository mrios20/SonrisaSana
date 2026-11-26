<?php
// Procesamiento del formulario de contacto en el servidor.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contacto.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$mensaje = trim($_POST["mensaje"] ?? "");

$errores = [];
if (strlen($nombre) < 2) {
    $errores[] = "El nombre debe contener al menos 2 caracteres.";
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo electrónico no es válido.";
}
if (strlen($mensaje) < 10) {
    $errores[] = "El mensaje debe contener al menos 10 caracteres.";
}

if (!empty($errores)) {
    http_response_code(400);
    ?>
    <!doctype html>
    <html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Revisar formulario</title><link rel="stylesheet" href="css/estilos.css"></head>
    <body><main class="seccion contenedor"><h1>Revisa tus datos</h1><ul>
    <?php foreach ($errores as $error): ?>
      <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
    <?php endforeach; ?>
    </ul><p><a class="boton" href="contacto.php">Volver al formulario</a></p></main></body></html>
    <?php
    exit;
}

// Destino de las consultas. Puedes cambiarlo por el correo indicado por la estudiante.
$destinatario = "mpriosa96@gmail.com";
$asunto = "Nueva consulta desde Clínica Dental Sonrisa Sana";
$cuerpo = "Nombre: " . $nombre . "\n";
$cuerpo .= "Correo: " . $correo . "\n\n";
$cuerpo .= "Mensaje:\n" . $mensaje . "\n";
$cabeceras = "From: no-reply@sonrisasana.freehosting.dev\r\n";
$cabeceras .= "Reply-To: " . $correo . "\r\n";
$cabeceras .= "Content-Type: text/plain; charset=UTF-8\r\n";

$enviado = mail($destinatario, $asunto, $cuerpo, $cabeceras);

if ($enviado) {
    header("Location: gracias.php");
    exit;
}

// Si el servidor no tiene habilitado mail(), se informa sin fingir el envío.
http_response_code(500);
?>
<!doctype html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>No se pudo enviar</title><link rel="stylesheet" href="css/estilos.css"></head>
<body>
<main class="seccion contenedor">
  <h1>No se pudo enviar el mensaje</h1>
  <p>El servidor de alojamiento no pudo procesar el envío de correo. Inténtalo más tarde o contáctanos por teléfono.</p>
  <p><a class="boton" href="contacto.php">Volver a contacto</a></p>
</main>
</body>
</html>
