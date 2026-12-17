<?php
require __DIR__.'/../recursos.php';
exigir(3);
$f = $panel->filtros($_GET);
responder($panel->resumen($f) + ['filtros'=>$f]);
