<?php
require __DIR__.'/../recursos.php';
$uid = exigir(1);
post();
$avisos->leer(entero($_POST['id'] ?? null),$uid);
http_response_code(204);
exit;
