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

// Conexión del parcial. Los valores por defecto corresponden a XAMPP local.
define('SERVIDOR', getenv('DB_HOST') ?: '127.0.0.1');
define('USUARIO', getenv('DB_USER') ?: 'root');
define('PASS', getenv('DB_PASS') === false ? '' : getenv('DB_PASS'));
define('PUERTO', (int)(getenv('DB_PORT') ?: 3306));
define('BASE', 'cent35_final');

$baseDatos = new Basededatos(SERVIDOR, USUARIO, PASS, BASE, PUERTO);
$usuarios = new Usuarios($baseDatos);
$panel = new Panel($baseDatos);
$documentos = new Documentos($baseDatos);
$comprobantes = new Comprobantes($baseDatos);
$inscripciones = new Inscripciones($baseDatos,$documentos,$comprobantes);
$avisos = new Avisos($baseDatos);
