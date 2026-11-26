<?php
$pageTitle = 'Contacto';
include __DIR__ . '/includes/header.php';
?>
<main>
<section class="pagina-hero">
<div class="contenedor">
<p class="etiqueta">ESTAMOS PARA AYUDARTE</p>
<h1>Contáctanos</h1>
<p>Envíanos tu consulta y con gusto te brindaremos información.</p>
</div>
</section>
<section class="seccion contenedor contacto-layout">
<div>
<h2>Información de contacto</h2>
<p><strong>Ubicación:</strong> Alajuela, Costa Rica</p>
<p><strong>Teléfono:</strong> 2222-2222</p>
<p><strong>Correo:</strong> info@sonrisasana.example</p>
<p>
<strong>Horario:</strong> lunes a viernes, de 8:00 a. m. a 5:00 p.
            m.
          </p>
<p class="nota">Los datos son de ejemplo y pueden actualizarse.</p>
</div>
<form action="enviar.php" class="formulario-contacto" id="formulario-contacto" method="post">
<div>
<label for="nombre">Nombre completo:</label><input id="nombre" name="nombre" required="" type="text"/>
</div>
<div>
<label for="correo">Correo electrónico:</label><input id="correo" name="correo" required="" type="email"/>
</div>
<div>
<label for="mensaje">Mensaje:</label><textarea id="mensaje" name="mensaje" required="" rows="5"></textarea>
</div>
<button class="boton" type="submit">Enviar mensaje</button><div aria-live="polite" class="mensajes-formulario" id="errores-formulario" role="alert"></div>

</form>
</section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
