<?php
include("conexionbd/basededatos.php");
include("conexionbd/inscripciones.php");
include("conexionbd/usuarios.php");
include("conexionbd/documentos.php");
include("conexionbd/comprobantes.php");

define('SERVIDOR', 'localhost');
define('USUARIO', 'root');
define('PASS', '');
define('BASE', 'inscripcionesinstitucion');

$baseDatos = new Basededatos(SERVIDOR, USUARIO, PASS, BASE);
$inscripciones = new Inscripciones($baseDatos);
$usuarios = new Usuarios($baseDatos);
$documentos = new Documentos($baseDatos);
$comprobantes = new Comprobantes($baseDatos);

?>