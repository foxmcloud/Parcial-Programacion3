<?php
// Ejecutar únicamente contra la copia de prueba local. Crea un alumno y su ficha.
if (PHP_SAPI !== 'cli') exit;
if (($argv[1] ?? '') !== '--demo') exit("Leé el README y ejecutá con --demo en la base de prueba.\n");
require __DIR__.'/../recursos.php';
session_write_close();
restore_exception_handler();
ini_set('display_errors','stderr');
// Usar la misma carpeta que se abrió en localhost. Solo se admite una URL local.
$url = rtrim($argv[2] ?? 'http://localhost/'.rawurlencode(basename(dirname(__DIR__))), '/').'/';
if (!in_array(parse_url($url, PHP_URL_HOST), ['localhost','127.0.0.1'], true) ||
    parse_url($url, PHP_URL_SCHEME) !== 'http') exit("Usá la dirección local de Apache.\n");

function verificar($condicion,$mensaje) {
    if (!$condicion) throw new RuntimeException($mensaje);
    echo "OK  $mensaje\n";
}
function pedir($c,$ruta,$datos=null,$esperado=200) {
    global $url;
    curl_setopt($c,CURLOPT_URL,$url.$ruta);
    if ($datos === null) curl_setopt($c,CURLOPT_HTTPGET,true);
    else curl_setopt($c,CURLOPT_POSTFIELDS,$datos);
    $r = curl_exec($c);
    $codigo = curl_getinfo($c,CURLINFO_HTTP_CODE);
    if ($codigo !== $esperado) throw new RuntimeException("$ruta HTTP $codigo. Se esperaba $esperado. ".substr((string)$r,0,150));
    echo "    HTTP $codigo  $ruta\n";
    return json_decode($r,true) ?? $r;
}
function entrar($nombre,$registrar=false) {
    $c = curl_init();
    curl_setopt_array($c,[CURLOPT_COOKIEFILE=>'',CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>10]);
    $s = pedir($c,'sesion.php');
    $auth = ['email'=>$nombre.'@example.test','password'=>'ClaseP3_26','csrf'=>$s['csrf']];
    if ($registrar) pedir($c,'usuarios/Registroinsert.php',$auth+['passwordr'=>$auth['password']],201);
    $u = pedir($c,'usuarios/logincheck.php',$auth);
    return [$c,$u['csrf']];
}
function adjunto($texto) {
    $p = new FPDF();
    $p->AddPage();
    $p->SetFont('Helvetica','',12);
    $p->Cell(0,10,$texto);
    $tmp = tempnam(sys_get_temp_dir(),'p3');
    $p->Output('F',$tmp);
    register_shutdown_function(function () use ($tmp) { unlink($tmp); });
    return new CURLFile($tmp,'application/pdf','ejemplo.pdf');
}

[$a,$ta] = entrar('admin1');
[$b,$tb] = entrar('admin2');
[$e,$te] = entrar('test'.bin2hex(random_bytes(4)),true);
[$otro,$to] = entrar('ana');
pedir($e,'home_docadmin.php',null,403);
pedir($e,'estadisticas.php',null,403);
pedir($e,'reporte.php',null,403);
pedir($e,'cambiar_estado.php',['csrf'=>$te],403);
pedir($a,'cambiar_estado.php',['csrf'=>'invalido'],403);
verificar(true,'01. Permisos y control CSRF');
$previo = pedir($a,'estadisticas.php');
$datos = ['csrf'=>$te,'nombres'=>'Eva','apellidos'=>'Ensayo',
    'domicilio'=>'Calle de prueba 5','dni'=>'10000005','fecha_nac'=>'2000-01-05',
    'carrera'=>'Mantenimiento'];
pedir($e,'alta_inscripcion.php',$datos+['dni_archivo'=>adjunto('DNI 1'),'titulo_archivo'=>adjunto('Titulo')],201);
pedir($e,'confirmar_inscripcion.php',['csrf'=>$te,'version'=>1]);
$m = pedir($e,'home_alumno.php');
$id = $m['ficha']['ID_INSCRIPCION'];
$doc = $m['documentos'][0]['ID_DOCUMENTO'];
pedir($otro,"detalle.php?id=$id",null,403);
pedir($otro,"archivo.php?tipo=doc&id=$doc",null,404);
$comp = $m['comprobante']['ID_COMPROBANTE'];
$pdf = pedir($e,"archivo.php?tipo=pdf&id=$comp");
verificar(str_starts_with($pdf,'%PDF'),'02. Privacidad de la ficha y descarga del comprobante propio');
$l = pedir($a,'home_docadmin.php?pagina=2');
$f = pedir($a,'home_docadmin.php?q=Leo&estado=Pendiente&carrera=Desarrollo+de+Software');
verificar($l['pagina']===2 && count($l['filas'])>0 && $f['total']===1,'03. Paginación y búsqueda combinada');
$ruta = 'cambiar_estado.php';
pedir($a,$ruta,['id'=>301,'version'=>2,'csrf'=>$ta,'nuevo'=>'Aprobada'],422);
verificar(pedir($a,'detalle.php?id=301')['ficha']['REVISION']==='Pendiente','04. Se impide aprobar sin título');
$x = pedir($a,"detalle.php?id=$id")['ficha']['VERSION_FILA'];
$y = pedir($b,"detalle.php?id=$id")['ficha']['VERSION_FILA'];
pedir($a,$ruta,['id'=>$id,'version'=>$x,'csrf'=>$ta,'nuevo'=>'Observada'],422);
pedir($a,$ruta,['id'=>$id,'version'=>$x,'csrf'=>$ta,'nuevo'=>'Observada','motivo'=>'Cambiar DNI']);
verificar(true,'05. Motivo obligatorio al observar');
pedir($b,$ruta,['id'=>$id,'version'=>$y,'csrf'=>$tb,'nuevo'=>'Rechazada','motivo'=>'Otro criterio'],409);
verificar(pedir($a,"detalle.php?id=$id")['ficha']['REVISION']==='Observada','10. Dos administradores con la misma versión. El segundo recibe 409');
$m = pedir($e,'home_alumno.php');
$aviso = $m['avisos'][0];
pedir($otro,'leida.php',['csrf'=>$to,'id'=>$aviso['id']],404);
pedir($e,'leida.php',['csrf'=>$te,'id'=>$aviso['id']],204);
verificar(str_contains($aviso['mensaje'],'Cambiar DNI') && pedir($e,'home_alumno.php')['avisos'][0]['leida']==1,'06. Aviso al alumno y marca de lectura');
$antes = array_column($documentos->listar($id),'RUTA','TIPO');
pedir($e,'mod_inscripcion.php',$datos+['version'=>$m['ficha']['VERSION_FILA'],'dni_archivo'=>adjunto('DNI 2')]);
$fin = array_column($documentos->listar($id),'RUTA','TIPO');
verificar($fin['titulo']===$antes['titulo'] && $fin['dni']!==$antes['dni'] &&
    !Documentos::resolver($antes['dni']) && Documentos::resolver($fin['dni']),'07. Se reemplaza solo el DNI y se conserva el título');
foreach (['Pendiente','Aprobada'] as $nuevo) {
    $v = pedir($a,"detalle.php?id=$id")['ficha']['VERSION_FILA'];
    pedir($a,$ruta,['id'=>$id,'version'=>$v,'csrf'=>$ta,'nuevo'=>$nuevo]);
}
$d = pedir($a,"detalle.php?id=$id");
verificar(array_column($d['historial'],'nuevo')===['Observada','Pendiente','Aprobada'],'08. Historial cronológico');
try {
    $baseDatos->ejecutarTransaccion(function () use ($baseDatos,$id) {
        $baseDatos->ejecutarModificacion("UPDATE inscripciones SET REVISION='Rechazada' WHERE ID_INSCRIPCION=?",[$id]);
        $baseDatos->ejecutarModificacion("INSERT INTO historial (inscripcion,anterior,nuevo,admin) VALUES (?,'Aprobada','Rechazada',201)",[$id]);
        // Fuerza un error de clave foránea al intentar notificar a un usuario inexistente.
        $baseDatos->ejecutarModificacion("INSERT INTO notificaciones (usuario,inscripcion,mensaje,estado) VALUES (-1,?,'Ensayo','Rechazada')",[$id]);
    });
    throw new RuntimeException('Se esperaba un error de clave foránea.');
} catch (mysqli_sql_exception $fallo) {
    verificar($fallo->getCode()===1452 && $d['ficha']===$inscripciones->obtenerInscripcionPorId($id) &&
        $d['historial']===$inscripciones->obtenerHistorialInscripcion($id),'09. Error SQL 1452. Se revierten la ficha y el historial');
}
$s = pedir($a,'estadisticas.php');
$rep = pedir($a,'reporte.php?desde=2026-06-01&hasta=2026-11-30');
verificar($s['total']===$previo['total']+1 && $s['estados']['Aprobada']===$previo['estados']['Aprobada']+1 &&
    $s['porcentaje']==round(100*$s['estados']['Aprobada']/$s['total'],2) && str_starts_with($rep,'%PDF'),'11. Totales, porcentaje y reporte FPDF');
pedir($e,'salir.php',['csrf'=>$te]);
pedir($e,'home_alumno.php',null,401);
echo "FIN. Se completaron los 11 escenarios.\n";
