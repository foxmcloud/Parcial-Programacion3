<?php
require __DIR__.'/recursos.php';
exigir(3);
// La navegación directa muestra la pantalla. Las llamadas de JavaScript reciben JSON.
if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'text/html')) {
    require __DIR__.'/index.php';
    exit;
}
$f = $panel->filtros($_GET);
$pagina = entero($_GET['pagina'] ?? 1);
$r = $panel->listado($f,$pagina);
responder($r + ['filtros'=>$f, 'carreras'=>$panel->carreras()]);
