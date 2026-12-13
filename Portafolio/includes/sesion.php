<?php
// ===== Sesion: se incluye al inicio de cada pagina =====

// primero el manejo de errores: desde aqui ningun error muestra datos del servidor
require_once __DIR__ . '/errores.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,          // dura hasta cerrar el navegador
        'path'     => '/',
        'httponly' => true,       // JavaScript no puede leer la cookie
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

// Devuelve el usuario con sesion activa o null
function usuario_actual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function hay_sesion(): bool
{
    return usuario_actual() !== null;
}

// Rol 1 = administrador, 2 = usuario estandar
function es_admin(): bool
{
    return (int) (usuario_actual()['id_rol'] ?? 0) === 1;
}

// Token CSRF: evita que otra pagina envie formularios en nombre del usuario
function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valido(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

// Cierra la sesion por completo: datos, cookie del navegador y archivo de sesion del servidor
function cerrar_sesion(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }

    session_destroy();
}

// Escapa texto para imprimirlo en HTML
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}
