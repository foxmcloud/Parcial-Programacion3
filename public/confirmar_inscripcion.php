<?php
require __DIR__.'/../recursos.php';
$uid = exigir(1);
post();
$inscripciones->confirmarInscripcion($uid,entero($_POST['version'] ?? null));
responder(['guardado'=>true]);
