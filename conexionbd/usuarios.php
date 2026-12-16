<?php
class Usuarios {
    public $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function buscar($email){
        return $this->base->una(
            'SELECT ID_USUARIO, PASSWORD_HASH, TIPO_USUARIO FROM usuarios WHERE USUARIO=?', [$email]); 
    }

    public function registrar($email, $clave, $copia): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !is_string($clave) || strlen($clave) < 8 || 
        strlen($clave) > 72 || $clave !== $copia) {
            throw new Problema('Revisa email y claves', 422);
        }
        try {
            $this->base->escribir(
                'INSERT INTO USUARIOS (USUARIO, PASSWORD_HASH, TIPO_USUARIO)
                VALUES (?,?,1)',
                [$email, password_hash($clave, PASSWORD_DEFAULT)]);
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) throw $e;
            throw new Problema('El correo ya esta registrado.', 409);

        }
    }


    /* 
    public function RegistrarUsuario($email, $pass, $tipo_usuario) {
        $query = $this->base->ejecutarQuery("INSERT INTO usuarios VALUES (DEFAULT, '$email', '$pass', $tipo_usuario)");
        return $query;
    }
     */
    
   
}
?>