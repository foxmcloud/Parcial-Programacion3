<?php
// Solo instala en una base vacía. Nunca reinicia las inscripciones existentes.
if (PHP_SAPI !== 'cli') exit;
function detener($mensaje) { fwrite(STDERR,$mensaje); exit(1); }
if (PHP_VERSION_ID < 80200) detener("Usá PHP 8.2 o superior.\n");
foreach (['mysqli','mysqlnd','mbstring','fileinfo','iconv','zlib'] as $modulo) {
    if (!extension_loaded($modulo)) detener("Falta la extensión $modulo en PHP.\n");
}
if (!is_writable(__DIR__.'/uploads')) detener("Habilitá escritura en uploads para tu usuario.\n");
$c = require __DIR__.'/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli($c['host'],$c['usuario'],$c['clave'],'',$c['puerto']);
    $db->set_charset('utf8mb4');
    $db->query('CREATE DATABASE IF NOT EXISTS cent35_final CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
    $db->select_db('cent35_final');
    $tablas = array_column($db->query('SHOW TABLES')->fetch_all(),0);
    if (!$tablas) {
        $db->multi_query(file_get_contents(__DIR__.'/cent35_final.sql'));
        while ($db->more_results()) $db->next_result();
        echo "Se creó cent35_final con los datos de ejemplo.\n";
    } elseif (array_diff(['roles','usuarios','inscripciones','documentos','comprobantes','historial','notificaciones'],$tablas)) {
        detener("La base ya tiene otras tablas o la importación quedó incompleta. Revisala antes de seguir.\n");
    } else {
        $db->query('SELECT VERSION_FILA,PRESENTADA_AT FROM inscripciones LIMIT 0');
        echo "La base ya existe. No se modificaron los registros.\n";
    }

} catch (mysqli_sql_exception $e) {
    $ayuda = match ($e->getCode()) {
        1044,1045 => 'Revisá usuario, clave y permisos en config.local.php.',
        2002,2003 => 'Iniciá MySQL y verificá host y puerto en config.local.php.',
        1054 => 'La base existente tiene otra estructura. Revisá el README antes de continuar.',
        default => 'Revisá la instalación de la base según README.md.'
    };
    detener("Error MySQL ".$e->getCode().". ".$ayuda."\n");
}
