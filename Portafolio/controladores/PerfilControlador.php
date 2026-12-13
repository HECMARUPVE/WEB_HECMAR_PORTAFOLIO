<?php
// ===== Controlador: perfil del usuario con sesion =====
// Prepara los datos de la cuenta para vistas/perfil.php. Sin SQL ni HTML.

require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class PerfilControlador
{
    // $cuenta viene del middleware (requiere_login), ya leida de la base de datos
    public static function datosVista(array $cuenta): array
    {
        return [
            'cuenta'   => $cuenta,
            'esAdmin'  => $cuenta['id_rol'] === UsuarioModelo::ROL_ADMIN,
            'alta'     => date('d/m/Y', strtotime($cuenta['creado_en'])),
            'enPerfil' => true,
        ];
    }
}
