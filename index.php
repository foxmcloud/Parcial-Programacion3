<?php
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('Cache-Control: no-store');
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inscripciones · CENT 35</title>
<link rel="icon" href="img/marca.svg">
<link rel="stylesheet" href="css/portal.css">
<script src="librerias/chart.js" defer></script>
<script src="js/portal.js" defer></script>
<script src="js/validar_archivo.js" defer></script>
<script src="js/alumno.js" defer></script>
<script src="js/panel.js" defer></script>
</head>
<body>
<div id="app"><p class="carga">Cargando el portal…</p></div>
<dialog id="dialogo" aria-labelledby="titulo"></dialog>
<div id="mensaje" role="status" hidden></div>
<noscript>Activá JavaScript para usar el portal de inscripciones.</noscript>
</body></html>
