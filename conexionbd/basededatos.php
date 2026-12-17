<?php
class Basededatos {
    private $conexion;

    function __construct($servidor, $usuario, $password, $base, $puerto = 3306) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conexion = new mysqli($servidor, $usuario, $password, $base, $puerto);
        $this->conexion->set_charset('utf8mb4');
        $this->conexion->query("SET time_zone = '-03:00'");
    }

    public function ejecutarConsulta($codSQL, $parametros = []) {
        $instruccionSQL = strtoupper(substr(trim($codSQL), 0,6));

        $consultaSQL = $this->conexion->prepare($codSQL);

        switch($instruccionSQL) {
            case 'INSERT':
            case 'UPDATE':
            case 'DELETE':
                $consultaSQL->execute($parametros);
                return $consultaSQL->affected_rows;

            case 'SELECT':
                $consultaSQL->execute($parametros);
                $resultado = $consultaSQL->get_result();
                $mostrarInfo = [];
                while($listarDatos=$resultado->fetch_assoc()){
                    $mostrarInfo[] = $listarDatos;
                }
                return $mostrarInfo;

            default:
                throw new Exception('Instruccion SQL no valida');
        }
    }

    public function obtenerRegistros($sql, $parametros = []){
        return $this->ejecutarConsulta($sql, $parametros);
    }

    public function obtenerRegistro($sql, $parametros = []){
        $resultado = $this->ejecutarConsulta($sql, $parametros);
        return $resultado[0] ?? null;
    }

    public function ejecutarModificacion($sql, $parametros = []){
        return $this->ejecutarConsulta($sql, $parametros);
    }

    public function obtenerUltimoId(){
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
}
