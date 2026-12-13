<?php
// ===== RUTA: /logout.php — cerrar sesion (destruye la sesion y su cookie) =====
require __DIR__ . '/includes/middleware.php';
require __DIR__ . '/controladores/AuthControlador.php';

AuthControlador::logout();
