<?php
require __DIR__.'/../validar_sesion.php';
post();
cerrar();
responder(['sesion'=>'cerrada']);
