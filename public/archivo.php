<?php
require __DIR__.'/../recursos.php';
$admin = ($_SESSION['rol'] ?? 0) === 3;
$uid = exigir($admin ? 3 : 1);
$id = entero($_GET['id'] ?? null);
$tipo = $_GET['tipo'] ?? '';
[$tabla,$pk] = match ($tipo) {
    'doc' => ['documentos','ID_DOCUMENTO'],
    'pdf' => ['comprobantes','ID_COMPROBANTE'],
    default => throw new Problema('Archivo inválido.', 400)
};
$sql = "SELECT a.RUTA FROM $tabla a
        JOIN inscripciones i ON i.ID_INSCRIPCION=a.ID_INSCRIPCION_FK
        WHERE a.$pk=?";
$p = [$id];
if ($admin) {
    $sql .= ' AND i.ESTADO=1';
} else {
    $sql .= ' AND i.ID_USUARIO_FK=?';
    $p[] = $uid;
}
$a = $baseDatos->obtenerRegistro($sql, $p);
$ruta = $a ? Documentos::resolver($a['RUTA']) : null;
if (!$ruta) throw new Problema('Archivo no disponible.', 404);
$ext = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
if (!in_array($ext,['pdf','jpg','jpeg','png'],true)) {
    throw new Problema('Formato no disponible.', 404);
}
header('Content-Type: application/octet-stream');
header('X-Content-Type-Options: nosniff');
header("Content-Disposition: attachment; filename=$tipo-$id.$ext");
readfile($ruta);
exit;
