<?php
include("conexionbd/basededatos.php");
include("conexionbd/inscripciones.php");
include("conexionbd/usuarios.php");
include("conexionbd/documentos.php");
include("conexionbd/comprobantes.php");
require_once __DIR__.'validar_sesion.php';
require_once __DIR__.'/conexionbd/panel.php';




define('ESTADOS', ['Pendiente', 'Observada', 'Aprobada', 'Rechazada']);
define('CARRERAS', ['Desarrollo de Software', 'Diseñador Grafico', 'Administracion de empresas', 'Mantenimiento']);
define('PRIVADO', __DIR__.'/uploads/');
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