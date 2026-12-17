<?php
// Configuración local. Las credenciales propias van en config.local.php o en el entorno.
$config = [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'puerto' => (int)(getenv('DB_PORT') ?: 3306),
    'usuario' => getenv('DB_USER') ?: 'root',
    'clave' => getenv('DB_PASS') === false ? '' : getenv('DB_PASS'),
    'base' => 'cent35_final'
];
if (is_file(__DIR__.'/config.local.php')) {
    $config = array_replace($config, require __DIR__.'/config.local.php');
}
return $config;
