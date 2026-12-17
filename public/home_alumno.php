<?php
require __DIR__.'/../recursos.php';
$uid = exigir(1);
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
