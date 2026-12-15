<?php
include("recursos.php");
require("validar_sesion.php");

$inscripciones->RegistrarInscripción($_POST['nombres'], $_POST['apellidos'], $_POST['domicilio'], $_POST['dni'], $_POST['fecha_nac'], $_POST['carrera'], $_SESSION["usuario_id"]);
$id_inscripcion = $inscripciones->ObtenerInscripcionIdUsuario($_SESSION["usuario_id"]);

$archivos = $_FILES['archivos'];

$carpeta = "uploads/" . $_SESSION["usuario_id"] . "/";  

for ($i = 0; $i < count($archivos['name']); $i++) {

    $nombre = "INSCRIPCION_".$_SESSION["usuario_id"]."_". basename($archivos['name'][$i]);
    $targetFile = "uploads/" . $_SESSION["usuario_id"] ."/". $nombre;
    $tmp = $archivos['tmp_name'][$i];
    $error  = $archivos['error'][$i];

   

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    if ($error === UPLOAD_ERR_OK) {
        // Procesar archivo
        move_uploaded_file($tmp, $targetFile);
    } 

    $documentos->insertarDocumentos($nombre,$targetFile,$id_inscripcion[0]["ID_INSCRIPCION"]);
}


//header("Location: home_alumno.php");
?>