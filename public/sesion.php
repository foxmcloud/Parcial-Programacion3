<?php
require __DIR__.'/../recursos.php';
responder(['csrf'=>$_SESSION['csrf'], 'rol'=>$_SESSION['rol'] ?? null,
    'email'=>$_SESSION['usuario_email'] ?? '', 'carreras'=>CARRERAS,'estados'=>ESTADOS]);
