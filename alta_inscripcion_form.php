<?php
require_once __DIR__.'/validar_sesion.php';
exigir(1);
header('Location: home_alumno.php?formulario=alta');
exit;
