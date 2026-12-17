<?php
require_once("librerias/fpdf186/fpdf.php");

function latin($texto): string {
        $s = iconv('UTF-8', 'Windows-1252//TRANSLIT', (string) $texto);
        if ($s === false) throw new RuntimeException('Conversion PDF');
        return $s;
    }

class Comprobantes {
    public $base;

    public function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function generar($i, &$nuevos): void {
        $id = $i['ID_INSCRIPCION'];
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Helvetica', 'B', 15);
        $pdf->Cell(0,12,latin("Inscripcion $id presentada"),0,1);
        $pdf->SetFont('Helvetica', '', 11);
        foreach (['NOMBRES','APELLIDOS','DNI','DOMICILIO', 'FECHA_NAC',
                    'CARRERA', 'CREATED_AT', 'UPDATED_AT'] as $k){
                        $pdf->MultiCell(0,7,latin($k.'    '.($i['k'] ?? '-')));
                    }
        $pdf->MultiCell(0,7,latin('Pendiente de revision al presentar.'));
        $ruta = bin2hex(random_bytes(16)).'.pdf';
        $pdf->Output('F', PRIVADO.$ruta);
        $this->base->escribir(
            'INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK)
            VALUES (?,?,?)', ["comprobante-$id.pdf", $ruta, $id]);

    }

}
?>