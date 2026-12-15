<?php
include("recursos.php");
require("validar_sesion.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$inscripciones->ConfirmarInscripcion($_GET['id_inscripcion']);

$carpeta = "../uploads/comprobantes/"; 

if (!is_dir($carpeta)) {
    mkdir($carpeta, 0777, true);
}

$datos_inscripcion = $inscripciones->ObtenerInscripcionIdInscripcion($_GET['id_inscripcion']);

$comprobantes->generarComprobante($_GET['id_inscripcion'], $datos_inscripcion);

header("Location: home_alumno.php?mensaje=Inscripcion Confirmada&pdf={$_GET['id_inscripcion']}");
?>