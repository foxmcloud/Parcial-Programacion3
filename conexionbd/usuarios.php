<?php
class Usuarios {
    public $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function RegistrarUsuario($email, $pass, $tipo_usuario) {
        $query = $this->base->ejecutarQuery("INSERT INTO usuarios VALUES (DEFAULT, '$email', '$pass', $tipo_usuario)");
        return $query;
    }
    
    
   
}
?>