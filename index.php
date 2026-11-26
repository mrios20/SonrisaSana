<?php
$pageTitle = 'Inicio';
include __DIR__ . '/includes/header.php';
?>
<main>
<section class="portada">
<div class="contenedor portada-contenido">
<div class="portada-texto">
<p class="etiqueta">TU SALUD, NUESTRA PRIORIDAD</p>
<h1>Una sonrisa sana cambia tu día</h1>
<p>
              Cuidamos tu salud bucodental con atención cercana, prevención y
              tratamientos adaptados a tus necesidades.
            </p>
<a class="boton" href="servicios.php">Conoce nuestros servicios</a>
</div>
<img alt="Ilustración de la Clínica Dental Sonrisa Sana" class="imagen-portada" src="img/clinica.svg"/>
</div>
</section>
<section class="seccion contenedor">
<div class="encabezado-seccion">
<p class="etiqueta">TE ACOMPAÑAMOS</p>
<h2>¿Por qué elegir Sonrisa Sana?</h2>
<p>Atención clara, cómoda y confiable.</p>
</div>
<div class="beneficios">
<article>
<h3>Atención cercana</h3>
<p>Escuchamos tus necesidades y te orientamos.</p>
</article>
<article>
<h3>Prevención</h3>
<p>Promovemos hábitos saludables para cuidar tu sonrisa.</p>
</article>
<article>
<h3>Compromiso</h3>
<p>Priorizamos la higiene y el bienestar de cada paciente.</p>
</article>
</div>
</section>
<section class="seccion seccion-color">
<div class="contenedor">
<div class="encabezado-seccion">
<p class="etiqueta">PREGUNTAS FRECUENTES</p>
<h2>Queremos resolver tus dudas</h2>
</div>
<div class="accordion">
<article class="accordion-item">
<h3>
<button aria-expanded="false" class="accordion-titulo" type="button">
                  ¿Cada cuánto debo visitar al dentista?<span aria-hidden="true">+</span>
</button>
</h3>
<div class="accordion-contenido">
<p>
                  La frecuencia depende de las necesidades de cada persona. Se
                  recomiendan controles periódicos según la indicación del
                  profesional.
                </p>
</div>
</article>
<article class="accordion-item">
<h3>
<button aria-expanded="false" class="accordion-titulo" type="button">
                  ¿Por qué es importante una limpieza dental?<span aria-hidden="true">+</span>
</button>
</h3>
<div class="accordion-contenido">
<p>
                  La limpieza profesional ayuda a retirar placa y sarro que no
                  siempre se eliminan con el cepillado diario.
                </p>
</div>
</article>
<article class="accordion-item">
<h3>
<button aria-expanded="false" class="accordion-titulo" type="button">
                  ¿Qué hago si tengo sensibilidad dental?<span aria-hidden="true">+</span>
</button>
</h3>
<div class="accordion-contenido">
<p>
                  Solicita una valoración para identificar la causa y recibir
                  recomendaciones adecuadas. Evita automedicarte.
                </p>
</div>
</article>
<article class="accordion-item">
<h3>
<button aria-expanded="false" class="accordion-titulo" type="button">
                  ¿Atienden consultas para niños?<span aria-hidden="true">+</span>
</button>
</h3>
<div class="accordion-contenido">
<p>
                  La atención infantil debe adaptarse a la edad y necesidades de
                  cada niño. Contáctanos para consultar disponibilidad.
                </p>
</div>
</article>
</div>
</div>
</section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
