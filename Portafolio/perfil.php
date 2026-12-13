<?php
// ===== RUTA DE USUARIO: /perfil.php — bienvenida y datos de la cuenta (cualquier rol con sesion) =====
//   1. Middleware   -> requiere_login(): sin sesion o con la cuenta inactiva, al login
//   2. Controlador  -> controladores/PerfilControlador.php
//   3. Vista        -> vistas/perfil.php

require __DIR__ . '/includes/middleware.php';
require __DIR__ . '/controladores/PerfilControlador.php';

$cuenta = requiere_login();

vista('perfil', PerfilControlador::datosVista($cuenta));
