<?php
// ===== RUTA: /admin.php — panel de gestion de usuarios (solo administradores) =====
//   1. Middleware   -> includes/middleware.php        (sin sesion: login | usuario estandar: 403)
//   2. Controlador  -> controladores/AdminControlador.php (valida, reglas de integridad)
//   3. Modelo / BD  -> modelos/UsuarioModelo.php       (consultas parametrizadas)
//   4. Vista        -> vistas/admin.php                (solo HTML)

require __DIR__ . '/includes/middleware.php';
require __DIR__ . '/controladores/AdminControlador.php';

solo_metodos(['GET', 'POST']);
$admin       = requiere_admin();   // protege la vista (GET) y todas las acciones (POST / fetch)
$controlador = new AdminControlador($admin);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controlador->procesar();      // crear, editar, estado o eliminar; siempre termina con una respuesta
}

vista('admin', $controlador->panel());
