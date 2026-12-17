<?php
// Solo se quita una carpeta de usuario que haya quedado vacía.
// Nunca se eliminan documentos que sigan en uso.
function eliminarCarpeta(int $idUsuario): void {
    if ($idUsuario < 1) return;
    $carpeta = PRIVADO.$idUsuario;
    if (is_dir($carpeta) && !is_link($carpeta) && scandir($carpeta) === ['.', '..']) {
        rmdir($carpeta);
    }
}
