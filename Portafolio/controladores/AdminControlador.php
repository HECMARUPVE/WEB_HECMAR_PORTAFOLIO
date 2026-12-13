<?php
// ===== Controlador: panel de administracion de usuarios =====
// Recibe la peticion ya autorizada por el middleware (requiere_admin), valida los datos,
// aplica las reglas de integridad y usa el modelo para guardar. No tiene SQL ni HTML.
//
// Codigos HTTP de las acciones:
//   formulario normal -> 303 See Other de regreso al panel (Post/Redirect/Get) con un aviso
//   fetch (switch)    -> JSON con 200 (ok), 403 (CSRF o regla de integridad),
//                        404 (no existe), 409 (correo repetido), 422 (datos invalidos), 503 (base de datos)

require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class AdminControlador
{
    public const POR_PAGINA = 10;   // usuarios por pagina en la tabla

    private UsuarioModelo $usuarios;
    private int $yo;                // id del administrador que hace la peticion

    public function __construct(array $admin, ?UsuarioModelo $usuarios = null)
    {
        $this->usuarios = $usuarios ?? new UsuarioModelo();
        $this->yo       = (int) $admin['id'];
    }

    // =============== ACCIONES (POST) ===============
    public function procesar(): void
    {
        if (!csrf_valido($_POST['csrf'] ?? null)) {
            $this->responder('error', ['La sesion del formulario expiro. Intenta de nuevo.'], 403);
        }

        $id = (int) ($_POST['id'] ?? 0);

        try {
            match ($_POST['accion'] ?? '') {
                'crear'    => $this->crear(),
                'editar'   => $this->editar($id),
                'estado'   => $this->cambiarEstado($id),
                'eliminar' => $this->eliminar($id),
                default    => $this->responder('error', ['Accion no valida.'], 400),
            };
        } catch (PDOException $ex) {
            // el detalle va al log; al usuario solo un mensaje generico
            error_log('AdminControlador: ' . $ex->getMessage());
            $duplicado = $ex->getCode() === '23000';
            $this->responder('error', [$duplicado
                ? 'Ese correo ya esta registrado.'
                : 'No se pudo guardar en la base de datos. Intenta mas tarde.'], $duplicado ? 409 : 503);
        }
    }

    private function crear(): void
    {
        $nombre   = trim($_POST['nombre'] ?? '');
        $correo   = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        $rol      = (int) ($_POST['id_rol'] ?? UsuarioModelo::ROL_ESTANDAR);
        $estado   = ($_POST['estado'] ?? '1') === '1' ? 1 : 0;
        $viejo    = compact('nombre', 'correo', 'rol', 'estado');   // para no borrar lo escrito si hay error

        $errores = self::validar($nombre, $correo, $rol);
        if (strlen($password) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        }
        if ($errores) {
            $this->responder('error', $errores, 422, $viejo);
        }
        if ($this->usuarios->correoOcupado($correo)) {
            $this->responder('error', ['Ese correo ya esta registrado.'], 409, $viejo);
        }

        $this->usuarios->crear($nombre, $correo, $password, $rol, $estado);
        $this->responder('exito', ["Usuario \"$nombre\" registrado."], 201);
    }

    private function editar(int $id): void
    {
        $nombre   = trim($_POST['nombre'] ?? '');
        $correo   = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        $rol      = (int) ($_POST['id_rol'] ?? UsuarioModelo::ROL_ESTANDAR);

        if (!$this->usuarios->buscarPorId($id)) {
            $this->responder('error', ['Ese usuario ya no existe.'], 404);
        }

        $errores = self::validar($nombre, $correo, $rol);
        if ($password !== '' && strlen($password) < 8) {
            $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
        }
        if ($errores) {
            $this->responder('error', $errores, 422);
        }
        // regla de integridad: el admin no puede quitarse a si mismo el rol
        if ($id === $this->yo && $rol !== UsuarioModelo::ROL_ADMIN) {
            $this->responder('error', ['No puedes quitarte el rol de administrador a ti mismo.'], 403);
        }
        if ($this->usuarios->correoOcupado($correo, $id)) {
            $this->responder('error', ['Ese correo ya lo usa otro usuario.'], 409);
        }

        $this->usuarios->actualizar($id, $nombre, $correo, $rol, $password !== '' ? $password : null);

        // si me edite a mi mismo, actualizo el saludo del menu
        if ($id === $this->yo) {
            $_SESSION['usuario']['nombre'] = $nombre;
            $_SESSION['usuario']['correo'] = $correo;
        }
        $this->responder('exito', ["Datos de \"$nombre\" actualizados."]);
    }

    private function cambiarEstado(int $id): void
    {
        // regla de integridad: el admin no puede desactivarse a si mismo
        if ($id === $this->yo) {
            $this->responder('error', ['No puedes desactivar tu propia cuenta.'], 403);
        }

        $usuario = $this->usuarios->alternarEstado($id);
        if (!$usuario) {
            $this->responder('error', ['Ese usuario ya no existe.'], 404);
        }

        $activo  = (int) $usuario['estado'] === 1;
        $totales = $this->usuarios->totales();

        // estado nuevo y contadores: el switch se actualiza sin recargar la pagina
        $this->responder('exito', ['"' . $usuario['nombre'] . '" ahora esta ' . ($activo ? 'activo.' : 'inactivo.')], 200, [], [
            'activo'  => $activo,
            'activos' => $totales['activos'],
            'total'   => $totales['total'],
        ]);
    }

    private function eliminar(int $id): void
    {
        // regla de integridad: el admin no puede eliminarse a si mismo
        if ($id === $this->yo) {
            $this->responder('error', ['No puedes eliminar tu propia cuenta.'], 403);
        }
        if (!$this->usuarios->eliminar($id)) {
            $this->responder('error', ['Ese usuario ya no existe.'], 404);
        }
        $this->responder('exito', ['Usuario eliminado.']);
    }

    // Valida los datos comunes de crear / editar. Devuelve la lista de errores.
    private static function validar(string $nombre, string $correo, int $rol): array
    {
        $errores = [];
        if ($nombre === '' || mb_strlen($nombre) > 100) {
            $errores[] = 'Escribe el nombre (maximo 100 caracteres).';
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 150) {
            $errores[] = 'Escribe un correo valido.';
        }
        if (!isset(UsuarioModelo::ROLES[$rol])) {
            $errores[] = 'Elige un rol valido.';
        }
        return $errores;
    }

    // fetch -> JSON con su codigo HTTP.  Formulario -> aviso en sesion y 303 de regreso a la misma pagina.
    private function responder(string $tipo, array $mensajes, int $codigo = 200, array $viejo = [], array $extra = []): void
    {
        if (es_ajax()) {
            responder_json($codigo, ['ok' => $tipo === 'exito', 'mensajes' => $mensajes] + $extra);
        }

        $_SESSION['admin_flash'] = ['tipo' => $tipo, 'mensajes' => $mensajes, 'viejo' => $viejo];
        parse_str((string) ($_POST['vista'] ?? ''), $datos);
        header('Location: ' . self::url(self::leerVista($datos)), true, 303);
        exit;
    }

    // =============== VISTA (GET) ===============
    // Junta todo lo que necesita vistas/admin.php
    public function panel(): array
    {
        $flash = $_SESSION['admin_flash'] ?? null;
        unset($_SESSION['admin_flash']);

        $vista         = self::leerVista($_GET);
        $totales       = $this->usuarios->totales();
        $totalFiltrado = $this->usuarios->contar($vista['q']);

        // si la pagina pedida ya no existe (p. ej. se borro el ultimo de la ultima pagina) se usa la ultima
        $totalPaginas    = max(1, (int) ceil($totalFiltrado / self::POR_PAGINA));
        $vista['pagina'] = min($vista['pagina'], $totalPaginas);
        $offset          = ($vista['pagina'] - 1) * self::POR_PAGINA;
        $usuarios        = $this->usuarios->listar($vista['q'], self::POR_PAGINA, $offset);

        return [
            'yo'            => $this->yo,
            'flash'         => $flash,
            'viejo'         => $flash['viejo'] ?? [],
            'totalGlobal'   => $totales['total'],
            'activos'       => $totales['activos'],
            'usuarios'      => $usuarios,
            'vista'         => $vista,
            'vistaQuery'    => http_build_query($vista),   // cada formulario lo manda para regresar a la misma pagina
            'totalFiltrado' => $totalFiltrado,
            'totalPaginas'  => $totalPaginas,
            'desde'         => $totalFiltrado ? $offset + 1 : 0,
            'hasta'         => $offset + count($usuarios),
            'paginas'       => self::numerosDePagina($vista['pagina'], $totalPaginas),
            'roles'         => UsuarioModelo::ROLES,
            'csrf'          => token_csrf(),
            'enAdmin'       => true,
        ];
    }

    // ----- Paginacion y busqueda (vienen por la URL: admin.php?pagina=2&q=gael) -----

    // Lee y limpia pagina / q de un arreglo ($_GET o lo que mando el formulario)
    public static function leerVista(array $datos): array
    {
        return [
            'pagina' => max(1, (int) ($datos['pagina'] ?? 1)),
            'q'      => mb_substr(trim((string) ($datos['q'] ?? '')), 0, 100),
        ];
    }

    // Arma "admin.php?..." sin parametros que sobran
    public static function url(array $vista, array $cambios = []): string
    {
        $v = array_merge($vista, $cambios);
        $params = array_filter([
            'pagina' => $v['pagina'] > 1 ? $v['pagina'] : null,
            'q'      => $v['q'] !== '' ? $v['q'] : null,
        ], fn($x) => $x !== null);
        return 'admin.php' . ($params ? '?' . http_build_query($params) : '');
    }

    // numeros de pagina a mostrar: 1 … 4 5 [6] 7 8 … 20
    private static function numerosDePagina(int $actual, int $total): array
    {
        $paginas = [];
        for ($p = 1; $p <= $total; $p++) {
            if ($p === 1 || $p === $total || abs($p - $actual) <= 2) {
                $paginas[] = $p;
            } elseif (end($paginas) !== '…') {
                $paginas[] = '…';
            }
        }
        return $paginas;
    }
}
