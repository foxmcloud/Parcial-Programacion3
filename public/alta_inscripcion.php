<?php
require __DIR__.'/../recursos.php';
$uid = exigir(1);
post();
$inscripciones->registrarInscripcion($uid,$_POST,$_FILES);
responder(['guardado'=>true],201);
