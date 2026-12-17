<?php
class Panel {
    private $base;
    public function __construct( Basededatos $db) {
        $this->base = $db;
    }

    public function carreras(): array {
        return array_column($this->base->obtenerRegistros(
            'SELECT DISTINCT CARRERA FROM INSCRIPCIONES 
            WHERE ESTADO=1 ORDER BY CARRERA'), 'CARRERA');
    }

    public function filtros(array $get): array {
        $f = [];
        foreach (['q'=>80, 'carrera'=>80, 'estado'=>10,
                  'desde'=>10, 'hasta'=>10] as $campo=>$max) {
                    $f[$campo] = texto($get[$campo] ?? '', $max, false);
                  }
        if ($f['estado'] !== '' && !in_array($f['estado'], ESTADOS, true) ){
            throw new Problema('Estado Invalido.', 422);
        }
        foreach (['desde','hasta'] as $k){ 
            if ($f[$k] !== '' && !fechaValida($f[$k])){
                throw new Problema('Fecha Invalida', 422);
            }
        }
        if ($f['desde'] && $f['hasta'] && $f['desde'] > $f['hasta']) {
            throw new Problema('El periodo esta invertido', 422);
        }
        return $f;

    }

    private function donde($f): array {
        $w = ['i.Estado=1'];
        $p = [];
        if ($f['q'] !== '') {
            $w[] = '(INSTR(i.NOMBRES,?)>0 or INSTR(i.APELLIDOS,?)>0 OR INSTR(i.DNI,?)>0)';
        }
        if ($f['estado'] !== ''){
            $w[] = 'i.REVISION=?';
            $p[] = $f['carrera'];
        }
        if ($f['carrera'] !== '') {
            $w[] = 'i.CARRERA=?';
            $p[] = $f['carrera'];
        }
        if ($f['desde'] !== '') {
            $w[] = 'i.CREATED_AT >= ?';
            $p[] = $f['desde'];
        }
        if ($f['hasta'] !== ''){
            $w[] = 'i.CREATED_AT < DATE_ADD(?, INTERVAL 1 DAY)';
            $p[] = $f['hasta'];
        }
        return [' FROM inscripciones i WHERE '.implode(' AND ', $w), $p];
    }

    public function listado($f, int $pagina): array {
        [$desde,$p] = $this->donde($f);
        $total = (int)$this->base->obtenerRegistro(
            'SELECT COUNT(*) AS n'.$desde,$p)['n'];

        $limite = 2;
        $paginas = max(1,(int)ceil($total/$limite));
        $pagina = min($pagina,$paginas);
        $salto = ($pagina-1)*$limite;
        $obtenerRegistros = $this->base->obtenerRegistros(
            'SELECT i.ID_INSCRIPCION, i.NOMBRES, i.APELLIDOS, i.DNI,
                    i.CARRERA, i.REVISION,i.CORREGIDA,i.CREATED_AT'.$desde.
                    ' ORDER BY i.CREATED_AT DESC, i.ID_INSCRIPCION DESC LIMIT ? OFFSET ?', array_merge($p, [$limite, $salto]));           
        return compact('total', 'pagina', 'paginas', 'obtenerRegistros');
    }

    public function resumen($f): array {
        [$desde,$p] = $this->donde($f);
        return $this->base->ejecutarTransaccion( function () use ($desde,$p){
            $r = $this->base->obtenerRegistro(
                "SELECT COUNT(*) n,
                COUNT(CASE WHEN i.REVISION='Aprobada' THEN 1 END) a".$desde, $p);
            $total = (int)$r['n'];
            $porcentaje = $total ? round(100*$r['a']/$total,2) : 0;

            $estados = array_fill_keys(ESTADOS, 0);
            $obtenerRegistros = $this->base->obtenerRegistros(
                'SELECT i.REVISION k, COUNT(*) n'.$desde.
                ' GROUP BY i.REVISION', $p);
            foreach ($obtenerRegistros as $x) $estados[$x['k']] = (int)$x['n'];
            
            $carreras = [];
            foreach ($this->base->obtenerRegistros(
                'SELECT i.CARRERA k, COUNT(*) n'.$desde.
                ' GROUP BY i.CARRERA ORDER BY k', $p) as $x) {
                    $carreras [$x['k']] = (int)$x['n'];
                }

            $meses = [];
            foreach($this->base->obtenerRegistros(
                "SELECT DATE_FORMAT(i.CREATED_AT, '%Y-%m') k, COUNT(*) n".
                $desde.' GROUP BY k ORDER BY k', $p) as $x){
                    $meses[$x['k']] = (int) $x['n'];
                }

            return compact('total','porcentaje','estados','carreras','meses');
        });
    }
    

}
   
?>