<?php
require __DIR__.'/../recursos.php';
exigir(3);
$f = $panel->filtros($_GET);
$r = $panel->resumen($f);

$pdf = new DocumentoPDF();
$pdf->SetAutoPageBreak(true,21);
$pdf->AddPage();
$pdf->titulo('Reporte de inscripciones');
$pdf->fila('Período de presentación', ($f['desde'] ?: 'Inicio').'    /    '.($f['hasta'] ?: 'Hasta hoy'));
foreach (['q'=>'Búsqueda','carrera'=>'Carrera','estado'=>'Estado'] as $k=>$label) {
    $pdf->fila($label, $f[$k] === '' ? 'Sin filtro' : $f[$k]);
}
$pdf->seccion('Resultados');
$pdf->fila('Total de presentadas',$r['total']);
$pdf->fila('Porcentaje de aprobación',str_replace('.',',',(string)$r['porcentaje']).' %');
foreach (['estados'=>'Por estado','carreras'=>'Por carrera'] as $k=>$titulo) {
    $pdf->seccion($titulo);
    foreach ($r[$k] as $etiqueta=>$n) {
        $pdf->SetFont('Helvetica','',11);
        $pdf->Cell(150,8,latin('  '.$etiqueta));
        $pdf->Cell(24,8,(string)$n,0,1,'R');
    }
}
$pdf->Output('D','inscripciones.pdf');
