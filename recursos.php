<?php
require_once("conexionbd/basededatos.php");
require_once("conexionbd/inscripciones.php");
require_once("conexionbd/usuarios.php");
require_once("conexionbd/documentos.php");
require_once("conexionbd/comprobantes.php");
require_once __DIR__.'/validar_sesion.php';
require_once __DIR__.'/conexionbd/panel.php';
require_once __DIR__.'/conexionbd/avisos.php';




define('ESTADOS', ['Pendiente', 'Observada', 'Aprobada', 'Rechazada']);
define('CARRERAS', ['Desarrollo de Software', 'Diseñador Grafico', 'Administracion de empresas', 'Mantenimiento']);
define('PRIVADO', __DIR__.'/uploads/');
define('SERVIDOR', 'localhost');
define('USUARIO', 'root');
define('PASS', '');
define('BASE', 'inscripcionesinstitucion');

$baseDatos = new Basededatos(SERVIDOR, USUARIO, PASS, BASE);
$usuarios = new Usuarios($baseDatos);
$panel = new Panel($baseDatos);
$documentos = new Documentos($baseDatos);
$comprobantes = new Comprobantes($baseDatos);
$inscripciones = new Inscripciones($baseDatos,$documentos,$comprobantes);
$avisos = new Avisos($baseDatos);






?>