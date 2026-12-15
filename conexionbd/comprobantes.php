<?php
include("librerias/fpdf186/fpdf.php");

class Comprobantes {
    public $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function insertarComprobantes($nombre, $ruta, $id_inscripcion) {
        $query = $this->base->ejecutarQuery("INSERT INTO comprobantes VALUES (DEFAULT, '$nombre', '$ruta', $id_inscripcion)");
        return $query;
    }

    public function obtenerRutaComprobantes($id_inscripcion) {
        $query = $this->base->ejecutarQuery("SELECT RUTA FROM comprobantes WHERE id_inscripcion_FK = '$id_inscripcion'  ");
        return $query;
    }

    public function generarComprobante($id_inscripcion, $datos_inscripcion) {
        
        $pdf = new FPDF();
        $pdf->AddPage();

        // Encabezado
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'Comprobante de Inscripcion',0,1,'C');
        $pdf->Ln(5);

        // Datos
        $pdf->SetFont('Arial','',12);

        function addField($pdf, $label, $value) {
            $pdf->SetFont('Arial','B',12);
            $pdf->Cell(50,10, utf8_decode($label . ":" ),0,0);
            $pdf->SetFont('Arial','',12);
            $pdf->Cell(0,10, utf8_decode($value),0,1);
        }

        // Campos
        addField($pdf, "N° Inscripcion",  $datos_inscripcion[0]["ID_INSCRIPCION"]);
        addField($pdf, "Nombre y Apellido", $datos_inscripcion[0]['NOMBRES'] . ' ' . $datos_inscripcion[0]['APELLIDOS']);
        addField($pdf, "DNI", $datos_inscripcion[0]["DNI"]);
        addField($pdf, "Domicilio", $datos_inscripcion[0]["DOMICILIO"]);
        addField($pdf, "Fecha de Nacimiento", date("d-m-Y", strtotime($datos_inscripcion[0]['FECHA_NAC'])));
        addField($pdf, "Carrera", $datos_inscripcion[0]["CARRERA"]);
        addField($pdf, "Estado", "Confirmado");
        addField($pdf, "Fecha de inscripción", date("d-m-Y", strtotime($datos_inscripcion[0]["CREATED_AT"])));
        addField($pdf, "Fecha ult. modificación", date("d-m-Y", strtotime($datos_inscripcion[0]["UPDATED_AT"])));


        // Pie
        $pdf->Ln(10);
        $pdf->SetFont('Arial','I',10);
        $pdf->Cell(0,10,'Emitido automaticamente - Sistema de Inscripciones',0,1,'C');

        $ruta = 'uploads/comprobantes/' . 'COMPROBANTE_'. $datos_inscripcion[0]["ID_INSCRIPCION"].'.pdf';
        $nombre = 'COMPROBANTE_'. $datos_inscripcion[0]["ID_INSCRIPCION"].'.pdf';
        
        $pdf->Output('F', 'uploads/comprobantes/' . 'COMPROBANTE_'. $datos_inscripcion[0]["ID_INSCRIPCION"].'.pdf');

       

        $this->insertarComprobantes($nombre,$ruta,$id_inscripcion);
    }


}
?>