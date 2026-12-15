<?php
class Documentos {
    public $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function insertarDocumentos($nombre, $ruta, $id_inscripcion) {
        $query = $this->base->ejecutarQuery("INSERT INTO documentos VALUES (DEFAULT, '$nombre', '$ruta', $id_inscripcion)");
        return $query;
    }

    public function removerDocumentos($id_inscripcion) {
        $query = $this->base->ejecutarQuery("DELETE FROM documentos WHERE ID_INSCRIPCION_FK=$id_inscripcion");
        return $query;
    }
}
?>