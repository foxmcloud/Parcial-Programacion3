<?php
class Documentos {
    public $base;

    function __construct($basedatos) {
        $this->base = $basedatos;
    }

    private function subir($f): ?string {
        if ($f === null || ($f['error'] ?? -1) === UPLOAD_ERR_NO_FILE){
            return null;
        }
        if (($f['error'] ?? -1) !== UPLOAD_ERR_OK || 
            !is_uploaded_file($f['tmp_name'])) {

            }
        $tmp = $f['tmp_name'];
        $bytes = filesize($tmp);
        if (!$bytes || $bytes > 5 * 1024 * 1024) {
            throw new Problema('Archivo Vacio o mayor a 5 MB', 422);
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $ext = ['application/pdf'=>'pdf', 'image/jpeg'=>'jpg',
                'image/png'=>'png'][$mime] ?? null;
        if (!$ext) throw new Problema('Usa PDF, JPG o PNG', 422);

        $id_usuario = (int) $_SESSION['usuario_id'];

        if ($id_usuario <= 0){
            throw new Problema('Usuario Invalido', 403);
        }

        $carpeta = $id_usuario . '/';

        if (!is_dir(PRIVADO.$carpeta)){
            mkdir(PRIVADO.$carpeta, 0750, true);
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
            'SELECT * FROM documentos WHERE ID_INSCRIPCION_FK=?, [$id]'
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
            if ($previo) $viejos[] = $previo['Ruta'];

            $nombre = $tipo.'.'.pathinfo($ruta, PATHINFO_EXTENSION);
            $this->base->escribir(
                'INSERT INTO documentos (ID_INSCRIPCION-FK,TIPO,NOMBRE,RUTA)
                VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE NOMBRE=?, RUTA=?',
                [$id, $tipo, $nombre, $ruta, $nombre, $ruta]);

        }
    }

    public static function limpiar(array $rutas): void{
        foreach($rutas as $r){
            if (!preg_match('#^([1-9][0-9]*/)?[a-f0-9]{32}\.(jpg|png|pdf)$#D', $r)) continue;
            if (is_file(PRIVADO.$r) && !unlink(PRIVADO.$r)) {
                error_log('QUedo un archivo privado para revisar');
            }
        }
    }


    public static function resolver(string $ruta): ?string {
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
            throw new Problema('Falta el DNI o el titulo legible', 422);
        }
    }
}
?>