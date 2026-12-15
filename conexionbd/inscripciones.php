<?php
class Inscripciones {
    public $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function RegistrarInscripción($nombres, $apellidos, $domicilio, $dni, $fecha_nac, $carrera, $id_usuario) {
        $query = $this->base->ejecutarQuery("INSERT INTO inscripciones (nombres, apellidos, domicilio, dni, fecha_nac, carrera, id_usuario_fk, created_at) VALUES ('$nombres', '$apellidos', '$domicilio','$dni', '$fecha_nac', '$carrera', '$id_usuario', NOW())");
        return $query;
    }

    public function ExisteInscripcion($id_usuario) {
        $query = $this->base->ejecutarQuery("SELECT * FROM inscripciones WHERE id_usuario_fk = '$id_usuario'  ");
        if(count($query) == 0 ){
            return false;
        } else {
            return true;
        }  
    }

    public function ObtenerInscripcionIdUsuario($id_usuario) {
        $query = $this->base->ejecutarQuery("SELECT * FROM inscripciones WHERE id_usuario_fk = '$id_usuario'  ");
        return $query; 
    }

    public function ObtenerInscripcionIdInscripcion($id_inscripcion) {
        $query = $this->base->ejecutarQuery("SELECT * FROM inscripciones WHERE id_inscripcion = '$id_inscripcion'  ");
        return $query; 
    }

    public function ModificarInscripcion($id_inscripcion,$nombres, $apellidos, $domicilio, $dni, $fecha_nac, $carrera) {
        $query = $this->base->ejecutarQuery("UPDATE inscripciones 
                                            SET nombres = '$nombres',
                                                apellidos = '$apellidos',
                                                domicilio = '$domicilio',
                                                dni = '$dni',
                                                fecha_nac = '$fecha_nac',
                                                carrera = '$carrera',
                                                updated_at = NOW()
                                            WHERE ID_INSCRIPCION = $id_inscripcion
                                            ");
        return $query;
    }

    public function ConfirmarInscripcion($id_inscripcion) {
        $query = $this->base->ejecutarQuery("UPDATE inscripciones 
                                            SET estado = '1',
                                            created_at = NOW()                                             
                                            WHERE ID_INSCRIPCION = $id_inscripcion
                                            ");
        return $query;
    }

    public function ObtenerInscripciones() {
        $query = $this->base->ejecutarQuery("SELECT * FROM inscripciones");
        return $query; 
    }

    
}
?>