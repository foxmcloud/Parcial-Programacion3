<?php
require __DIR__.'/../recursos.php';
exigir(3);
$f = $panel->filtros($_GET);
$pagina = entero($_GET['pagina'] ?? 1);
$r = $panel->listado($f,$pagina);
responder($r + ['filtros'=>$f, 'carreras'=>$panel->carreras()]);
