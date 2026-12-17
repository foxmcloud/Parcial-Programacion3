<?php
require __DIR__.'/recursos.php';
$uid = exigir(1);
// La navegación directa muestra la pantalla. Las llamadas de JavaScript reciben JSON.
if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'text/html')) {
    require __DIR__.'/index.php';
    exit;
}
$i = $inscripciones->obtenerInscripcionPorUsuario($uid);
$docs = [];
$pdf = null;
if ($i) {
    $id = $i['ID_INSCRIPCION'];
    $docs = $documentos->listar($id);
    foreach ($docs as $n=>$doc) unset($docs[$n]['RUTA']);
    $pdf = $inscripciones->obtenerComprobanteInscripcion($id);
}
responder([
    'ficha'=>$i,
    'documentos'=>$docs,
    'comprobante'=>$pdf,
    'avisos'=>$avisos->propias($uid)
]);
