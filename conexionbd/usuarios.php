<?php
class Usuarios {
    private $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    public function buscar($email){
        return $this->base->obtenerRegistro(
            'SELECT ID_USUARIO, PASSWORD_HASH, TIPO_USUARIO FROM usuarios WHERE USUARIO=?', [$email]);
    }

    public function registrar($email, $clave, $copia): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !is_string($clave) || strlen($clave) < 8 ||
        str_contains($clave, "\0") || strlen($clave) > 72 || $clave !== $copia) {
            throw new Problema('Revisá el correo y las contraseñas (8 a 72 bytes).', 422);
        }
        try {
            $this->base->ejecutarModificacion(
                'INSERT INTO usuarios (USUARIO, PASSWORD_HASH, TIPO_USUARIO)
                VALUES (?,?,1)',
                [$email, password_hash($clave, PASSWORD_DEFAULT)]);
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) throw $e;
            throw new Problema('El correo ya está registrado.', 409);

        }
    }

}
