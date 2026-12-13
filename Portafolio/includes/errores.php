<?php
// ===== Manejo global de errores y respuestas HTTP =====
// Se carga primero en cada peticion (desde includes/sesion.php).
// Objetivo: el usuario NUNCA ve rutas, consultas SQL ni datos de conexion.
// El detalle tecnico se guarda solo en el log del servidor (error_log).

// los errores no se imprimen en la pagina; se escriben en el log
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// se guarda la salida en un buffer: si algo falla a la mitad, se descarta lo impreso
// y se muestra solo la pagina de error (sin HTML a medias)
ob_start();

// La peticion viene de fetch() y espera JSON (p. ej. el switch de estado)
function es_ajax(): bool
{
    return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
}

// Responde JSON con su codigo HTTP y termina
function responder_json(int $codigo, array $datos): void
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

// Respuesta de error generica: 500 (fallo del servidor) o 503 (base de datos no disponible)
function error_servidor(int $codigo = 500): void
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    $mensaje = $codigo === 503
        ? 'El servicio no esta disponible en este momento. Intenta mas tarde.'
        : 'Ocurrio un error inesperado. Intenta mas tarde.';

    if (es_ajax()) {
        responder_json($codigo, ['ok' => false, 'mensajes' => [$mensaje]]);
    }

    http_response_code($codigo);
    require __DIR__ . '/../vistas/error.php';
    exit;
}

// Cualquier excepcion que nadie atrapo (p. ej. la base de datos se cayo)
set_exception_handler(function (Throwable $ex): void {
    error_log(get_class($ex) . ': ' . $ex->getMessage() . ' en ' . $ex->getFile() . ':' . $ex->getLine());
    error_servidor($ex instanceof PDOException ? 503 : 500);
});

// Errores fatales de PHP (no pasan por el manejador de excepciones)
register_shutdown_function(function (): void {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        error_log("Error fatal: {$error['message']} en {$error['file']}:{$error['line']}");
        error_servidor(500);
    }
});

// 405 Method Not Allowed: la ruta solo acepta estos metodos HTTP
function solo_metodos(array $permitidos): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', $permitidos, true)) {
        while (ob_get_level()) {
            ob_end_clean();
        }
        http_response_code(405);
        header('Allow: ' . implode(', ', $permitidos));
        exit('405 Method Not Allowed');
    }
}
