<?php
require __DIR__.'/../../recursos.php';
post();
$usuarios->registrar(texto($_POST['email'] ?? '', 50),
    $_POST['password'] ?? null, $_POST['passwordr'] ?? null);
responder(['creado'=>true],201);
