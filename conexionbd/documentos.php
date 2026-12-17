<?php
require_once __DIR__.'/../GestionArchivos/EliminarCarpeta.php';
class Documentos {
    private $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    private function subir($f): ?string {
        if ($f === null || ($f['error'] ?? -1) === UPLOAD_ERR_NO_FILE){
            return null;
        }
        if (($f['error'] ?? -1) !== UPLOAD_ERR_OK ||
            !is_uploaded_file($f['tmp_name'])) {
            throw new Problema('No se pudo recibir el archivo. Revisá el tamaño.', 422);
        }
        $tmp = $f['tmp_name'];
        $bytes = filesize($tmp);
        if (!$bytes || $bytes > 5 * 1024 * 1024) {
            throw new Problema('Archivo vacío o mayor a 5 MB', 422);
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $ext = ['application/pdf'=>'pdf', 'image/jpeg'=>'jpg',
                'image/png'=>'png'][$mime] ?? null;
        if (!$ext) throw new Problema('Usá PDF, JPG o PNG', 422);

        $id_usuario = (int) $_SESSION['usuario_id'];

        if ($id_usuario <= 0){
            throw new Problema('Usuario Invalido', 403);
        }

        $carpeta = $id_usuario . '/';

        if (!is_dir(PRIVADO.$carpeta)){
            if (!mkdir(PRIVADO.$carpeta, 0750, true) && !is_dir(PRIVADO.$carpeta)) {
                throw new Problema('Apache necesita permiso de escritura en uploads.', 500);
            }
        }

        if (!is_writable(PRIVADO.$carpeta)) {
            throw new Problema('Apache necesita permiso de escritura en uploads y sus subcarpetas.', 500);
        }

        $nombre = bin2hex(random_bytes(16)).'.'.$ext;

        $ruta = $carpeta . $nombre;

        if(!move_uploaded_file($tmp, PRIVADO. $ruta)){
            throw new RuntimeException('Error al mover el archivo');
        }

        return $ruta;

    }

    public function listar($id): array {
        return $this->base->obtenerRegistros(
            'SELECT * FROM documentos WHERE ID_INSCRIPCION_FK=? ORDER BY TIPO', [$id]
        );
    }

    public function guardar($id, $files, &$nuevos, &$viejos) : void{
        foreach (['dni', 'titulo'] as $tipo){
            $ruta = $this->subir($files[$tipo.'_archivo'] ?? null);
            if ($ruta === null) continue;
            $nuevos[] = $ruta;

            $previo = $this->base->obtenerRegistro(
                'SELECT RUTA FROM documentos
                WHERE ID_INSCRIPCION_FK=? AND TIPO=?', [$id,$tipo]);
            if ($previo) $viejos[] = $previo['RUTA'];

            $nombre = $tipo.'.'.pathinfo($ruta, PATHINFO_EXTENSION);
            $this->base->ejecutarModificacion(
                'INSERT INTO documentos (ID_INSCRIPCION_FK,TIPO,NOMBRE,RUTA)
                VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE NOMBRE=?, RUTA=?',
                [$id, $tipo, $nombre, $ruta, $nombre, $ruta]);

        }
    }

    public static function limpiar(array $rutas): void{
        foreach($rutas as $r){
            if (!preg_match('#^([1-9][0-9]*/)?[a-f0-9]{32}\.(jpg|png|pdf)$#D', $r)) continue;
            if (is_file(PRIVADO.$r) && !unlink(PRIVADO.$r)) {
                error_log('Quedó un archivo privado para revisar');
            }
            if (str_contains($r, '/')) eliminarCarpeta((int)dirname($r));
        }
    }

    public static function resolver(string $ruta): ?string {
        if (!preg_match('#^([1-9][0-9]*/)?[a-f0-9]{32}\.(jpg|png|pdf)$#D', $ruta)) return null;
        $raiz = realpath(PRIVADO);
        $archivo = realpath(PRIVADO.$ruta);
        if (!$raiz || !$archivo ||
        !str_starts_with($archivo, $raiz.DIRECTORY_SEPARATOR) ||
        !is_file($archivo) || !is_readable($archivo) ||
        !filesize($archivo)) return null;
        return $archivo;
    }

    public function exigirCompletos($id): void {
        $ok = [];
        foreach ($this->listar($id) as $d){
            if ($d['TIPO'] && self::resolver($d['RUTA'])){
                $ok[$d['TIPO']] = true;
            }
        }
        if (!isset($ok['dni'], $ok['titulo'])) {
            throw new Problema('Falta el DNI o el título legible', 422);
        }
    }
}
