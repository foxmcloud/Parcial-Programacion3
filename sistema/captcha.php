<?php
session_start();

// 1. Crear una cadena aleatoria de 5 caracteres
$caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // evita O y 0 confusos
$captcha_text = '';
for ($i = 0; $i < 5; $i++) {
    $captcha_text .= $caracteres[rand(0, strlen($caracteres)-1)];
}

// Guardar captcha en la sesión para verificar después
$_SESSION['captcha'] = $captcha_text;

// 2. Crear imagen
$ancho = 120;
$alto = 40;
$imagen = imagecreate($ancho, $alto);

// Colores
$color_fondo = imagecolorallocate($imagen, 255, 255, 255); // blanco
$color_texto = imagecolorallocate($imagen, 0, 0, 0);       // negro

// 3. Escribir el texto en la imagen
imagestring($imagen, 5, 25, 10, $captcha_text, $color_texto);

// 4. Enviar la cabecera de imagen
header('Content-Type: image/png');

// 5. Generar la imagen
imagepng($imagen);

// 6. Liberar memoria
imagedestroy($imagen);
?>
