<?php
if (!isset($pageTitle)) {
    $pageTitle = "Clínica Dental Sonrisa Sana";
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Clínica Dental Sonrisa Sana en Alajuela, Costa Rica.">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Clínica Dental Sonrisa Sana</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="encabezado">
  <div class="contenedor barra-superior">
    <a class="logo" href="index.php" aria-label="Sonrisa Sana, inicio">
      <span class="logo-icono" aria-hidden="true">✦</span>
      <span>Sonrisa <strong>Sana</strong><small>CLÍNICA DENTAL</small></span>
    </a>
    <div class="acciones-header">
      <button class="boton-tema" id="boton-tema" type="button" aria-label="Activar modo oscuro" title="Cambiar tema">
        <span class="icono-tema" aria-hidden="true">🌙</span>
      </button>
      <button class="boton-menu" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="menu-principal">
        <span></span><span></span><span></span>
      </button>
    </div>
    <nav class="menu-principal" id="menu-principal" aria-label="Menú principal">
      <ul>
        <li><a href="index.php">Inicio</a></li>
        <li><a href="nosotros.php">Nosotros</a></li>
        <li><a href="servicios.php">Servicios</a></li>
        <li><a href="contacto.php">Contacto</a></li>
      </ul>
    </nav>
  </div>
</header>
