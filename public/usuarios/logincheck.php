<?php
require __DIR__.'/../../recursos.php';
post();
$email = texto($_POST['email'] ?? '', 50);
$clave = $_POST['password'] ?? null;
$u = $usuarios->buscar($email);
if (!$u || !is_string($clave) ||
    !password_verify($clave, $u['PASSWORD_HASH'])) {
    throw new Problema('Correo o clave incorrectos.', 401);
}
$rol = (int) $u['TIPO_USUARIO'];
if (!in_array($rol, [1,3], true)) {
    throw new Problema('Este rol no tiene un panel habilitado.', 403);
}

session_regenerate_id(true);
$_SESSION = [
    'usuario_id' => (int) $u['ID_USUARIO'], 'rol' => $rol,
    'usuario_email' => $email, 'ultima' => time(),
    'csrf' => bin2hex(random_bytes(32))
];
responder(['rol'=>$rol, 'csrf'=>$_SESSION['csrf']]);
