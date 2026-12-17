<?php
class Avisos {
    private $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function propias($uid): array {
        return $this->base->ObtenerRegistros(
            'SELECT * FROM notificaciones WHERE usuario=?
            ORDER BY fecha DESC, id DESC', [$uid]
        );
    }

    public function leer($id, $uid): void {
        $n = $this->base->escribir('UPDATE notificaciones SET leida=1
                                    where id=? and usuario=? and leida =0', [$id, $uid]);
        if (!$n && !$this->base->ObtenerRegistro("SELECT id FROM notificaciones WHERE id=? AND usuario=?", [$id, $uid])){
            throw new Problema('Aviso no disponible.', 404);
        }
    }
    
   
}
?>