<?php
// ===== Vista: perfil del usuario (solo HTML) =====
// Los datos los prepara PerfilControlador::datosVista(): $cuenta, $esAdmin, $alta.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil | HABC</title>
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

    <main class="login">
        <!-- Columna 1: bienvenida -->
        <div class="login-bienvenida">
            <p class="contactoetiqueta">Mi cuenta</p>
            <h1 class="login-titulo">Bienvenido, <span><?= e($cuenta['nombre']) ?></span></h1>
            <p class="login-texto">Ya iniciaste sesion. Ahora puedes ver mi CV y descargar mis proyectos desde el portafolio.</p>

            <div class="perfil-accesos">
                <a href="index.php#Proyectos" class="btn-enviar">Ver proyectos <i class="fa-solid fa-folder-open" aria-hidden="true"></i></a>
                <?php if ($esAdmin): ?>
                    <a href="admin.php" class="btn-secundario"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Panel de administrador</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Columna 2: datos de la cuenta -->
        <div class="contacto-form login-form">
            <div class="login-avatar" aria-hidden="true">
                <i class="fa-solid fa-user"></i>
            </div>
            <h2 class="contacto-subtitulo">Datos de la cuenta</h2>

            <dl class="perfil-datos">
                <div>
                    <dt><i class="fa-solid fa-hashtag" aria-hidden="true"></i> ID</dt>
                    <dd><?= $cuenta['id'] ?></dd>
                </div>
                <div>
                    <dt><i class="fa-solid fa-user" aria-hidden="true"></i> Nombre</dt>
                    <dd><?= e($cuenta['nombre']) ?></dd>
                </div>
                <div>
                    <dt><i class="fa-solid fa-envelope" aria-hidden="true"></i> Usuario</dt>
                    <dd><?= e($cuenta['correo']) ?></dd>
                </div>
                <div>
                    <dt><i class="fa-solid fa-id-badge" aria-hidden="true"></i> Rol</dt>
                    <dd><span class="perfil-rol rol-<?= $cuenta['id_rol'] ?>"><?= $esAdmin ? 'Administrador' : 'Usuario estandar' ?></span></dd>
                </div>
                <div>
                    <dt><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Estado</dt>
                    <dd><span class="perfil-activo">Activo</span></dd>
                </div>
                <div>
                    <dt><i class="fa-solid fa-calendar" aria-hidden="true"></i> Miembro desde</dt>
                    <dd><?= e($alta) ?></dd>
                </div>
            </dl>

            <a href="logout.php?token=<?= e(token_csrf()) ?>" class="login-regresar perfil-salir">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Cerrar sesión
            </a>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="JS/menu.js?v=2"></script>
</body>
</html>
