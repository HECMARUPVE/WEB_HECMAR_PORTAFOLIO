<?php
// ===== Modelo: acceso a la tabla "usuarios" =====
// Es el UNICO lugar del proyecto con SQL de usuarios.
// - Todas las consultas son parametrizadas (prepare + execute): no hay inyeccion SQL.
// - Las contraseñas solo entran aqui en texto plano para cifrarse con bcrypt; nunca se guardan sin cifrar.

require_once __DIR__ . '/../config/conexion.php';

class UsuarioModelo
{
    public const ROL_ADMIN    = 1;
    public const ROL_ESTANDAR = 2;
    public const ROLES        = [self::ROL_ADMIN => 'Administrador', self::ROL_ESTANDAR => 'Usuario estandar'];

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? conexion();
    }

    // ---------- Lectura ----------

    // Datos publicos de un usuario (sin la contraseña)
    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre, correo, id_rol, estado, creado_en FROM usuarios WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // Incluye el hash de la contraseña: solo para verificar el login
    public function buscarParaLogin(string $correo): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre, correo, password, id_rol, estado FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->execute([$correo]);
        return $stmt->fetch() ?: null;
    }

    public function correoOcupado(string $correo, int $exceptoId = 0): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM usuarios WHERE correo = ? AND id <> ? LIMIT 1');
        $stmt->execute([$correo, $exceptoId]);
        return (bool) $stmt->fetchColumn();
    }

    // Contadores de toda la tabla: ['total' => n, 'activos' => n]
    public function totales(): array
    {
        $fila = $this->pdo->query('SELECT COUNT(*) AS total, COALESCE(SUM(estado = 1), 0) AS activos FROM usuarios')->fetch();
        return ['total' => (int) $fila['total'], 'activos' => (int) $fila['activos']];
    }

    // Cuantos usuarios coinciden con la busqueda (nombre, correo o id exacto)
    public function contar(string $busqueda = ''): int
    {
        [$where, $params] = $this->filtro($busqueda);
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM usuarios $where");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // Una pagina de usuarios que coinciden con la busqueda
    public function listar(string $busqueda, int $limite, int $desde): array
    {
        [$where, $params] = $this->filtro($busqueda);
        // limite y desde son enteros calculados por el servidor (se fuerzan con max/int)
        $limite = max(1, $limite);
        $desde  = max(0, $desde);
        $stmt = $this->pdo->prepare("SELECT id, nombre, correo, id_rol, estado FROM usuarios $where ORDER BY id LIMIT $limite OFFSET $desde");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ---------- Escritura ----------

    public function crear(string $nombre, string $correo, string $password, int $rol = self::ROL_ESTANDAR, int $estado = 1): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO usuarios (nombre, correo, password, id_rol, estado) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $correo, self::cifrar($password), $rol, $estado ? 1 : 0]);
        return (int) $this->pdo->lastInsertId();
    }

    // $password = null: se conserva la contraseña actual
    public function actualizar(int $id, string $nombre, string $correo, int $rol, ?string $password = null): void
    {
        if ($password !== null) {
            $stmt = $this->pdo->prepare('UPDATE usuarios SET nombre = ?, correo = ?, id_rol = ?, password = ? WHERE id = ?');
            $stmt->execute([$nombre, $correo, $rol, self::cifrar($password), $id]);
        } else {
            $stmt = $this->pdo->prepare('UPDATE usuarios SET nombre = ?, correo = ?, id_rol = ? WHERE id = ?');
            $stmt->execute([$nombre, $correo, $rol, $id]);
        }
    }

    // Activo <-> inactivo. Devuelve el usuario ya actualizado, o null si no existe.
    public function alternarEstado(int $id): ?array
    {
        $stmt = $this->pdo->prepare('UPDATE usuarios SET estado = 1 - estado WHERE id = ?');
        $stmt->execute([$id]);
        return $this->buscarPorId($id);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    // ---------- Internos ----------

    // bcrypt: el hash incluye su propia "sal" aleatoria
    private static function cifrar(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    // WHERE de la busqueda; % y _ escritos por el usuario se buscan como texto normal
    private function filtro(string $busqueda): array
    {
        if ($busqueda === '') {
            return ['', []];
        }
        $like = '%' . addcslashes($busqueda, '%_\\') . '%';
        return [
            'WHERE nombre LIKE ? OR correo LIKE ? OR id = ?',
            [$like, $like, ctype_digit($busqueda) ? (int) $busqueda : 0],
        ];
    }
}
