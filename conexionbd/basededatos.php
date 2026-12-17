<?php
class Basededatos {
    private $conexion;

    function __construct($servidor, $usuario, $password, $base) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conexion = new mysqli($servidor, $usuario, $password, $base);
        $this->conexion->set_charset('utf8mb4');
    }



    public function ejecutarQuery($codSQL, $parametros = []) {
        $instruccionSQL = strtoupper(substr(trim($codSQL), 0,6));

        $consultaSQL = $this->conexion->prepare($codSQL);

        switch($instruccionSQL) {
            case 'INSERT':
            case 'UPDATE':
            case 'DELETE':
                $consultaSQL->execute($parametros);
                return $consultaSQL->affected_rows;
                break;
            case 'SELECT':
                $consultaSQL->execute($parametros);
                $resultado = $consultaSQL->get_result();
                $mostrarInfo = [];
                while($listarDatos=$resultado->fetch_assoc()){
                    $mostrarInfo[] = $listarDatos;
                }
                return $mostrarInfo;
                break;
            default:
                throw new Exception('Instruccion SQL no valida');
        }
    }

    public function ObtenerRegistros($sql, $parametros = []){
        return $this->ejecutarQuery($sql, $parametros);
    }

    public function ObtenerRegistro($sql, $parametros = []){
        $resultado = $this->ejecutarQuery($sql, $parametros);
        return $resultado[0] ?? null;
    }

    public function escribir($sql, $parametros = []){
        return $this->ejecutarQuery($sql, $parametros);
    }

    public function id(){
        return $this->conexion->insert_id;
    }

    public function ejecutarTransaccion(callable $trabajo){

        $this->conexion->begin_transaction();

        try {
            $resultado = $trabajo();
            $this->conexion->commit();
            return $resultado;
            
        } catch (Throwable $e) {
            $this->conexion->rollback();
            throw $e;
        }

    }



/* 
    public function getResult($codSQL)
    {
        $instruccionSQL = strtoupper(substr($codSQL, 0, 6));

        switch ($instruccionSQL) {
            case 'INSERT':
            case 'UPDATE':
            case 'DELETE':
                $consultaSQL = $this->conexion->query($codSQL);
                break;
            case 'SELECT':
                $consultaSQL = $this->conexion->query($codSQL);
                return $consultaSQL;
                break;
        }
    } */
}
?>