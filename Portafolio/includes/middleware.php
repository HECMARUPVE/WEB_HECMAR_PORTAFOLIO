<?php
// ===== Middlewares de autenticacion y autorizacion =====
// Cada ruta llama UNA de estas funciones al inicio, antes de mostrar nada:
//
//   Ruta publica (index.php) ........ verificar_sesion();
//   Ruta solo invitados (login.php) . solo_invitados();
//   Ruta de usuario (perfil.php) .... $usuario = requiere_login();
//   Ruta de administrador (admin.php) $usuario = requiere_admin();
//
// Todas vuelven a leer al usuario de la base de datos en CADA peticion. Asi, si un
// administrador lo desactiva, le quita el rol o lo elimina, el cambio aplica de inmediato.
//
// Codigos HTTP que usa:
//   302 -> sin sesion: redirige al login
//   401 -> sin sesion en una peticion fetch (JSON)
//   403 -> sesion valida pero sin permiso (usuario estandar en el panel)

require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/vista.php';
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

const ROL_ADMIN    = UsuarioModelo::ROL_ADMIN;
const ROL_ESTANDAR = UsuarioModelo::ROL_ESTANDAR;

// Pagina a la que va cada rol al iniciar sesion
function destino_por_rol(int $rol): string
{
    return $rol === ROL_ADMIN ? 'admin.php' : 'perfil.php';
}

// Revisa la sesion contra la base de datos.
// Devuelve el usuario vigente, o null si no hay sesion.
function usuario_vigente(): ?array
{
    static $revisado = false, $usuario = null;
    if ($revisado) {
        return $usuario;
    }
    $revisado = true;

    if (!hay_sesion()) {
        return null;
    }

    $fila = (new UsuarioModelo())->buscarPorId((int) usuario_actual()['id']);

    // eliminado o desactivado por un admin: se cierra su sesion en esta misma peticion
    if (!$fila || (int) $fila['estado'] !== 1) {
        cerrar_sesion();
        if (es_ajax()) {
            responder_json(401, ['ok' => false, 'mensajes' => ['Tu sesion fue cerrada.']]);
        }
        header('Location: login.php?cuenta=' . ($fila ? 'inactiva' : 'eliminada'));
        exit;
    }

    // mantiene al dia los datos que usa el menu (nombre o rol pudieron cambiar)
    $_SESSION['usuario']['nombre'] = $fila['nombre'];
    $_SESSION['usuario']['correo'] = $fila['correo'];
    $_SESSION['usuario']['id_rol'] = (int) $fila['id_rol'];

    $fila['id']     = (int) $fila['id'];
    $fila['id_rol'] = (int) $fila['id_rol'];
    return $usuario = $fila;
}

// ---------- Ruta publica: cualquiera entra, pero una sesion invalida se cierra ----------
function verificar_sesion(): ?array
{
    try {
        return usuario_vigente();
    } catch (PDOException $ex) {
        error_log($ex->getMessage());   // la pagina publica se sigue mostrando aunque falle la base
        return usuario_actual();
    }
}

// ---------- Ruta solo para invitados (login / registro) ----------
function solo_invitados(): void
{
    $usuario = verificar_sesion();
    if ($usuario) {
        header('Location: ' . destino_por_rol((int) $usuario['id_rol']));
        exit;
    }
}

// ---------- Autenticacion: hay que haber iniciado sesion ----------
function requiere_login(): array
{
    $usuario = usuario_vigente();
    if (!$usuario) {
        if (es_ajax()) {
            responder_json(401, ['ok' => false, 'mensajes' => ['Inicia sesion para continuar.']]);
        }
        header('Location: login.php');
        exit;
    }
    return $usuario;
}

// ---------- Autorizacion: ademas hay que ser administrador ----------
function requiere_admin(): array
{
    $usuario = requiere_login();
    if ($usuario['id_rol'] !== ROL_ADMIN) {
        prohibido();
    }
    return $usuario;
}

// 403 Forbidden: aplica a la URL escrita a mano y a peticiones POST / fetch al panel.
// En el navegador responde 403 y ademas redirige solo al perfil a los pocos segundos.
function prohibido(): void
{
    error_log('403: usuario ' . (usuario_actual()['id'] ?? '?') . ' intento entrar a ' . ($_SERVER['REQUEST_URI'] ?? ''));

    if (es_ajax()) {
        responder_json(403, ['ok' => false, 'mensajes' => ['No tienes permiso para esta accion.']]);
    }

    http_response_code(403);
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        while (ob_get_level()) {
            ob_end_clean();
        }
        exit('403 Forbidden: no tienes permiso para esta accion.');
    }

    $segundos = 5;
    header("Refresh: $segundos; url=perfil.php");   // redireccion segura a su propia pagina
    vista('403', ['segundos' => $segundos]);
    exit;
}
