<?php
// ===== RUTA PUBLICA: /login.php — iniciar sesion y registrarse =====
//   1. Middleware   -> solo_invitados(): con sesion activa se va a su pagina segun su rol
//   2. Controlador  -> controladores/AuthControlador.php
//   3. Vista        -> vistas/login.php

require __DIR__ . '/includes/middleware.php';
require __DIR__ . '/controladores/AuthControlador.php';

solo_metodos(['GET', 'POST']);
solo_invitados();

$controlador = new AuthControlador();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controlador->procesar();      // si entra bien, redirige; si no, deja los errores para la vista
}

vista('login', $controlador->datosVista());
