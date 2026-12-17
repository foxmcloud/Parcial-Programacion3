<?php
// Se conserva el generador de imagen del parcial para instalaciones con GD.
// El registro actual valida el formulario en PHP sin depender de esta extensión.
require_once __DIR__.'/../validar_sesion.php';
if (!function_exists('imagecreate')) {
    http_response_code(404);
    exit;
}
$letras = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$codigo = '';
for ($i=0; $i<5; $i++) {
    $codigo .= $letras[random_int(0, strlen($letras)-1)];
}
$_SESSION['captcha'] = $codigo;
$imagen = imagecreate(120,40);
imagecolorallocate($imagen,255,255,255);
$tinta = imagecolorallocate($imagen,0,0,0);
imagestring($imagen,5,25,10,$codigo,$tinta);
header('Content-Type: image/png');
imagepng($imagen);
