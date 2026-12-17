<?php
require_once __DIR__.'/validar_sesion.php';
require_once __DIR__.'/conexionbd/basededatos.php';
require_once __DIR__.'/conexionbd/inscripciones.php';
require_once __DIR__.'/conexionbd/usuarios.php';
require_once __DIR__.'/conexionbd/documentos.php';
require_once __DIR__.'/conexionbd/comprobantes.php';
require_once __DIR__.'/conexionbd/panel.php';
require_once __DIR__.'/conexionbd/avisos.php';

define('ESTADOS', ['Pendiente','Observada','Aprobada','Rechazada']);
define('CARRERAS', ['Desarrollo de Software','Diseño Gráfico','Administración de Empresas','Mantenimiento']);
define('PRIVADO', __DIR__.'/uploads/');

$c = require __DIR__.'/config.php';
$baseDatos = new Basededatos($c['host'],$c['usuario'],$c['clave'],$c['base'],$c['puerto']);
$usuarios = new Usuarios($baseDatos);
$panel = new Panel($baseDatos);
$documentos = new Documentos($baseDatos);
$comprobantes = new Comprobantes($baseDatos);
$inscripciones = new Inscripciones($baseDatos,$documentos,$comprobantes);
$avisos = new Avisos($baseDatos);
