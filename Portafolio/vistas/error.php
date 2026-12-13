<?php
// ===== Vista: error del servidor (500 / 503) =====
// Pagina independiente (sin menu ni sesion) para que se muestre aunque falle todo lo demas.
// Recibe: $codigo, $mensaje (textos genericos, sin detalles tecnicos)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?= (int) $codigo ?> | HABC</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="CSS/style.css?v=5">
    <link rel="stylesheet" href="CSS/login.css?v=4">
    <link rel="stylesheet" href="CSS/perfil.css?v=2">
</head>
<body>
    <main class="login pagina-centrada">
        <div class="contacto-form login-form tarjeta-aviso">
            <div class="login-avatar avatar-prohibido" aria-hidden="true">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <p class="codigo-error"><?= (int) $codigo ?></p>
            <h1 class="contacto-subtitulo">Algo salio mal</h1>
            <p class="login-texto"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
            <a href="index.php" class="btn-enviar btn-login">
                Volver al inicio <i class="fa-solid fa-house" aria-hidden="true"></i>
            </a>
        </div>
    </main>
</body>
</html>
