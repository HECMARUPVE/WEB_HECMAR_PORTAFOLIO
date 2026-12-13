<?php
// ===== Controlador: autenticacion (iniciar sesion, registrarse, cerrar sesion) =====
// No tiene SQL (usa el modelo) ni HTML (la vista es vistas/login.php).
//
// Codigos HTTP del formulario de login / registro:
//   303 -> entro bien: redirige a su pagina segun el rol (admin -> panel, estandar -> perfil)
//   401 -> correo o contraseña incorrectos
//   403 -> cuenta inactiva, o formulario vencido (CSRF)
//   409 -> el correo ya esta registrado
//   422 -> datos invalidos
//   503 -> la base de datos no responde

require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class AuthControlador
{
    private UsuarioModelo $usuarios;
    private array $errores = [];
    private array $viejo   = [];     // lo que escribio el usuario, para no borrarlo si hay error
    private string $aviso  = '';
    private string $pestana;

    public function __construct(?UsuarioModelo $usuarios = null)
    {
        $this->usuarios = $usuarios ?? new UsuarioModelo();
        $this->pestana  = ($_GET['tab'] ?? '') === 'registro' ? 'registro' : 'login';

        // motivo por el que se llego al login (lo pone el middleware o el logout)
        switch ($_GET['cuenta'] ?? '') {
            case 'inactiva':
                $this->errores[] = 'Tu cuenta se encuentra inactiva. Contacta al administrador.';
                break;
            case 'eliminada':
                $this->errores[] = 'Tu cuenta ya no existe. Contacta al administrador.';
                break;
            case 'salio':
                $this->aviso = 'Cerraste sesion correctamente.';
                break;
        }
    }

    // =============== POST: login o registro ===============
    public function procesar(): void
    {
        $accion = $_POST['accion'] ?? '';
        $this->pestana = $accion === 'registro' ? 'registro' : 'login';

        if (!csrf_valido($_POST['csrf'] ?? null)) {
            $this->fallo(403, 'La sesion del formulario expiro. Recarga la pagina e intenta de nuevo.');
            return;
        }

        try {
            $accion === 'registro' ? $this->registro() : $this->login();
        } catch (PDOException $ex) {
            error_log('AuthControlador: ' . $ex->getMessage());   // el detalle solo va al log
            $duplicado = $ex->getCode() === '23000';            // registro simultaneo con el mismo correo
            $this->fallo($duplicado ? 409 : 503, $duplicado
                ? 'Ese correo ya esta registrado. Inicia sesion.'
                : 'No se pudo conectar con la base de datos. Intenta mas tarde.');
        }
    }

    private function login(): void
    {
        $correo   = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        $this->viejo['correo_login'] = $correo;

        if ($correo === '' || $password === '') {
            $this->fallo(422, 'Escribe tu correo y tu contraseña.');
            return;
        }

        $usuario = $this->usuarios->buscarParaLogin($correo);

        // mensaje generico: no decimos si fallo el correo o la contraseña
        if (!$usuario || !password_verify($password, $usuario['password'])) {
            $this->fallo(401, 'Correo o contraseña incorrectos.');
            return;
        }
        // control de cuenta inactiva: el servidor bloquea el acceso
        if ((int) $usuario['estado'] !== 1) {
            $this->fallo(403, 'Tu cuenta se encuentra inactiva. Contacta al administrador.');
            return;
        }

        $this->iniciarSesion($usuario);
    }

    private function registro(): void
    {
        $nombre    = trim($_POST['nombre'] ?? '');
        $correo    = trim($_POST['correo'] ?? '');
        $password  = $_POST['password'] ?? '';
        $confirmar = $_POST['confirmar'] ?? '';
        $this->viejo['nombre']          = $nombre;
        $this->viejo['correo_registro'] = $correo;

        if ($nombre === '' || mb_strlen($nombre) > 100) {
            $this->errores[] = 'Escribe tu nombre (maximo 100 caracteres).';
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 150) {
            $this->errores[] = 'Escribe un correo valido.';
        }
        if (strlen($password) < 8) {
            $this->errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        }
        if ($password !== $confirmar) {
            $this->errores[] = 'Las contraseñas no coinciden.';
        }
        if ($this->errores) {
            http_response_code(422);
            return;
        }
        if ($this->usuarios->correoOcupado($correo)) {
            $this->fallo(409, 'Ese correo ya esta registrado. Inicia sesion.');
            return;
        }

        // quien se registra solo siempre es usuario estandar y activo
        $id = $this->usuarios->crear($nombre, $correo, $password, UsuarioModelo::ROL_ESTANDAR, 1);
        $this->iniciarSesion(['id' => $id, 'nombre' => $nombre, 'correo' => $correo, 'id_rol' => UsuarioModelo::ROL_ESTANDAR]);
    }

    // Inicia la sesion de forma segura y manda a cada rol a su pagina
    private function iniciarSesion(array $usuario): void
    {
        session_regenerate_id(true);   // nuevo id de sesion: evita fijacion de sesion
        $_SESSION['usuario'] = [
            'id'     => (int) $usuario['id'],
            'nombre' => $usuario['nombre'],
            'correo' => $usuario['correo'],
            'id_rol' => (int) $usuario['id_rol'],
        ];
        unset($_SESSION['csrf']);      // token nuevo para la sesion nueva

        header('Location: ' . destino_por_rol((int) $usuario['id_rol']), true, 303);
        exit;
    }

    // =============== Cerrar sesion ===============
    // Solo con el token correcto (evita cierres forzados desde otra pagina)
    public static function logout(): void
    {
        if (csrf_valido($_GET['token'] ?? null)) {
            cerrar_sesion();
            header('Location: login.php?cuenta=salio', true, 303);
            exit;
        }
        header('Location: index.php', true, 303);
        exit;
    }

    // =============== Datos para vistas/login.php ===============
    public function datosVista(): array
    {
        return [
            'pestana' => $this->pestana,
            'errores' => $this->errores,
            'viejo'   => $this->viejo,
            'aviso'   => $this->aviso,
            'csrf'    => token_csrf(),
            'enLogin' => true,
        ];
    }

    private function fallo(int $codigo, string $mensaje): void
    {
        http_response_code($codigo);
        $this->errores[] = $mensaje;
    }
}
