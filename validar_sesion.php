<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
date_default_timezone_set('America/Argentina/Buenos_Aires');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

class Problema extends RuntimeException {}

function responder(array $datos, int $codigo = 200): never {
    $json = json_encode($datos, JSON_UNESCAPED_UNICODE |
                        JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($codigo);
    echo $json;
    exit;
}

set_exception_handler(function (Throwable $e) {
    if ($e instanceof Problema) {
        responder(['error'=>$e->getMessage()], $e->getCode());
    }
    $ref = bin2hex(random_bytes(4));
    error_log("$ref ".get_class($e).' #'.$e->getCode().' '.
        basename($e->getFile()).' L'.$e->getLine());
    responder(['error'=>'No se pudo completar la operación.',
               'referencia'=>$ref], 500);
});
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true, 'samesite' => 'Lax', 'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_name('cent35_final');
session_start();
if (isset($_SESSION['usuario_id']) && time()-($_SESSION['ultima'] ?? 0)>1800) {
    cerrar();
    throw new Problema('Sesión vencida. Volvé a ingresar.',401);
}

function cerrar(): void {
    $_SESSION = [];
    setcookie(session_name(), '', time()-3600, '/');
    session_destroy();
}

function exigir(int $rol): int {
    if (empty($_SESSION['usuario_id'])) {
        throw new Problema('Iniciá sesión.', 401);
    }
    if (time() - ($_SESSION['ultima'] ?? 0) > 1800) {
        cerrar();
        throw new Problema('Sesión vencida. Volvé a ingresar.', 401);
    }
    $_SESSION['ultima'] = time();
    if ($_SESSION['rol'] !== $rol) {
        throw new Problema('Acceso denegado.', 403);
    }
    return (int) $_SESSION['usuario_id'];
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        throw new Problema('Se requiere POST.', 405);
    }
    if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0)
        throw new Problema('Revisá el tamaño de los archivos y el límite de PHP.',413);
    $t = $_POST['csrf'] ?? null;
    if (!is_string($t) || !hash_equals($_SESSION['csrf'], $t)) {
        throw new Problema('Formulario vencido. Recargá la página.', 403);
    }
}

function entero($valor): int {
    if (!is_scalar($valor)) throw new Problema('ID inválido.', 422);
    $n = filter_var($valor, FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]);
    if ($n === false) throw new Problema('Número inválido.', 422);
    return $n;
}

function texto($valor, int $max, bool $obligatorio = true): string {
    if (!is_string($valor)) throw new Problema('Texto inválido.', 422);
    $v = trim($valor);
    if (($obligatorio && $v === '') || mb_strlen($v) > $max) {
        throw new Problema("Revisá el campo. Máximo $max caracteres.", 422);
    }
    return $v;
}

function fechaValida(string $v): bool {
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $v);
    return $d && $d->format('Y-m-d') === $v;
}
