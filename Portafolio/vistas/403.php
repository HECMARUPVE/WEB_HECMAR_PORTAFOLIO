<?php
// ===== Vista: 403 Forbidden (la muestra prohibido() en includes/middleware.php) =====
// Recibe: $segundos (tiempo antes de redirigir al perfil)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso denegado | HABC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="CSS/style.css?v=5">
    <link rel="stylesheet" href="CSS/login.css?v=4">
    <link rel="stylesheet" href="CSS/perfil.css?v=2">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="login pagina-centrada">
        <div class="contacto-form login-form tarjeta-aviso">
            <div class="login-avatar avatar-prohibido" aria-hidden="true">
                <i class="fa-solid fa-ban"></i>
            </div>
            <p class="codigo-error">403</p>
            <h1 class="contacto-subtitulo">Acceso denegado</h1>
            <p class="login-texto">Esta seccion es solo para administradores. Tu cuenta no tiene permiso para ver el panel de gestion de usuarios.</p>
            <p class="aviso-redireccion"><i class="fa-solid fa-rotate" aria-hidden="true"></i> Te llevaremos a tu perfil en <strong id="cuenta-regresiva"><?= (int) $segundos ?></strong> segundos.</p>
            <a href="perfil.php" class="btn-enviar btn-login">
                Ir a mi perfil <i class="fa-solid fa-user" aria-hidden="true"></i>
            </a>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="JS/menu.js?v=2"></script>
</body>
</html>
