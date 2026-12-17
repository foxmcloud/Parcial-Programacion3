<?php
require_once __DIR__.'/../librerias/fpdf186/fpdf.php';

function latin($texto): string {
    $s = iconv('UTF-8', 'Windows-1252//TRANSLIT', (string)$texto);
    if ($s === false) throw new RuntimeException('Conversión PDF');
    return $s;
}

// Formato común del comprobante personal y del reporte administrativo.
class DocumentoPDF extends FPDF {
    public function Header() {
        $this->SetFillColor(13,63,62);
        $this->Rect(0,0,210,26,'F');
        $this->SetTextColor(255);
        $this->SetFont('Helvetica','B',14);
        $this->Cell(92,7,'CENT 35    /    Inscripciones');
        $this->SetFont('Helvetica','',10);
        $this->Cell(0,7,latin('Generado el '.date('d/m/Y H:i').'   (ARG)'),0,1,'R');
        $this->SetY(34);
        $this->SetTextColor(21,56,59);
    }
    public function Footer() {
        $this->SetY(-18);
        $this->SetTextColor(80,105,105);
        $this->SetFont('Helvetica','',9);
        $this->Cell(0,6,latin('CENT 35   /   Gestión académica                                            Página '.$this->PageNo()));
    }
    public function titulo($texto) {
        $this->SetFont('Helvetica','B',17);
        $this->MultiCell(0,10,latin($texto));
        $this->Ln(3);
    }
    public function seccion($texto) {
        $this->Ln(4);
        $this->SetFont('Helvetica','B',12);
        $this->SetFillColor(226,241,234);
        $this->Cell(0,10,latin('  '.$texto),0,1,'L',true);
    }
    public function fila($titulo,$valor) {
        $this->SetFont('Helvetica','',11);
        $this->Cell(65,8,latin('  '.$titulo));
        $this->SetFont('Helvetica','B',11);
        $this->MultiCell(0,8,latin($valor));
    }
}

class Comprobantes {
    private $base;
    public function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function generar($i, &$nuevos): void {
        $id = $i['ID_INSCRIPCION'];
        $pdf = new DocumentoPDF();
        $pdf->AddPage();
        $pdf->titulo("Comprobante de inscripción N° $id");
        $pdf->seccion('Datos al momento del envío');
        $pdf->fila('Postulante',$i['NOMBRES'].' '.$i['APELLIDOS']);
        $pdf->fila('DNI',$i['DNI']);
        $pdf->fila('Fecha de nacimiento',date('d/m/Y',strtotime($i['FECHA_NAC'])));
        $pdf->fila('Domicilio',$i['DOMICILIO']);
        $pdf->fila('Carrera',$i['CARRERA']);
        $pdf->fila('Presentación',date('d/m/Y H:i',strtotime($i['PRESENTADA_AT'])));
        $pdf->Ln(8);
        $pdf->SetFont('Helvetica','',11);
        $pdf->MultiCell(0,7,latin('La inscripción queda pendiente de revisión. Esta constancia acredita la presentación. Consultá el estado y los avisos desde el portal.'));
        if (!is_writable(PRIVADO)) {
            throw new Problema('Apache necesita permiso de escritura en uploads para el comprobante.', 500);
        }
        $ruta = bin2hex(random_bytes(16)).'.pdf';
        $nuevos[] = $ruta;
        $pdf->Output('F', PRIVADO.$ruta);
        $this->base->ejecutarModificacion(
            'INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES (?,?,?)',
            ["comprobante-$id.pdf", $ruta, $id]);
    }
}
