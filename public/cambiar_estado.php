<?php
require __DIR__.'/../recursos.php';
$admin = exigir(3);
post();
$id = entero($_POST['id'] ?? null);
$version = entero($_POST['version'] ?? null);
$nuevo = texto($_POST['nuevo'] ?? '',10);
$motivo = texto($_POST['motivo'] ?? '',500,false);
$inscripciones->cambiarEstadoInscripcion($id,$version,$nuevo,$motivo,$admin);
responder(['actualizada'=>$id]);
