<?php

session_start(); // activo sesion para acceder a variable Session.

require("../recursos.php");

post();
$usuarios->registrar(texto($_POST['email'] ?? '', 50),$_POST['password'] ?? null, $_POST['passwordr'] ?? null);
responder(['creado'=>true], 201);

//$tipo_usuario = $_POST['tipo_usuario'];

header("Location: ../index.php");

?>
