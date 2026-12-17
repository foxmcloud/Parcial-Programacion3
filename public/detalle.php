<?php
require __DIR__.'/../recursos.php';
exigir(3);
$id = entero($_GET['id'] ?? null);
$i = $inscripciones->obtenerInscripcionPorId($id);
$docs = $documentos->listar($id);
foreach ($docs as $n=>$doc) unset($docs[$n]['RUTA']);
responder([
    'ficha'=>$i, 'documentos'=>$docs,
    'comprobante'=>$inscripciones->obtenerComprobanteInscripcion($id),
    'historial'=>$inscripciones->obtenerHistorialInscripcion($id),
    'opciones'=>$inscripciones->obtenerEstadosDisponiblesInscripcion($i)
]);
