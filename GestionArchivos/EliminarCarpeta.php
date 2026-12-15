<?php

function eliminarCarpeta($carpeta) {
    if (!is_dir($carpeta)) {
        return false; // No existe
    }

    $objetos = scandir($carpeta);

    foreach ($objetos as $objeto) {
        if ($objeto != "." && $objeto != "..") {

            $ruta = $carpeta . "/" . $objeto;

            // Si es carpeta → se elimina con recursividad
            if (is_dir($ruta)) {
                eliminarCarpeta($ruta);
            } else {
                unlink($ruta); // Eliminar archivo
            }
        }
    }

    return rmdir($carpeta); // Eliminar carpeta vacía
}

?>