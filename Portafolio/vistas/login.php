<?php
// ===== Vista: iniciar sesion / registrarse (solo HTML) =====
// Los datos los prepara AuthControlador::datosVista(): $pestana, $errores, $viejo, $aviso.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | HABC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- estilos generales del portafolio + estilos propios del login -->
    <link rel="stylesheet" href="CSS/style.css?v=5">
    <link rel="stylesheet" href="CSS/login.css?v=4">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main>
        <section id="login" class="login">

            <!-- Columna 1: bienvenida -->
            <div class="login-bienvenida">
                <p class="contactoetiqueta">Acceso</p>
                <h1 class="login-titulo">Bienvenido a mi <span>portafolio</span></h1>
                <p class="login-texto">Inicia sesion o crea una cuenta para descargar mis proyectos.</p>

                <div class="login-figuras" aria-hidden="true">
                    <span class="figura figura1"><i class="fa-solid fa-lock"></i></span>
                    <span class="figura figura2"><i class="fa-solid fa-database"></i></span>
                    <span class="figura figura3"><i class="fa-solid fa-code"></i></span>
                    <span class="figura figura4"><i class="fa-solid fa-user-shield"></i></span>
                </div>
            </div>

            <!-- Columna 2: tarjeta con pestañas -->
            <div class="contacto-form login-form" data-pestana="<?= $pestana ?>">
                <div class="login-avatar" aria-hidden="true">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="login-tabs" role="tablist">
                    <button type="button" class="login-tab" role="tab" id="tab-login" aria-controls="formulario-login" data-tab="login" aria-selected="<?= $pestana === 'login' ? 'true' : 'false' ?>">Iniciar sesión</button>
                    <button type="button" class="login-tab" role="tab" id="tab-registro" aria-controls="formulario-registro" data-tab="registro" aria-selected="<?= $pestana === 'registro' ? 'true' : 'false' ?>">Registrarse</button>
                </div>

                <?php if ($aviso): ?>
                    <div class="form-estado exito login-errores login-aviso" role="status">
                        <p><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?= e($aviso) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($errores): ?>
                    <div class="form-estado error login-errores" role="alert">
                        <?php foreach ($errores as $error): ?>
                            <p><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?= e($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- ===== Formulario: iniciar sesion ===== -->
                <form class="login-panel" id="formulario-login" role="tabpanel" aria-labelledby="tab-login" method="post" action="login.php" <?= $pestana === 'login' ? '' : 'hidden' ?>>
                    <input type="hidden" name="accion" value="login">
                    <input type="hidden" name="csrf" value="<?= e(token_csrf()) ?>">

                    <div class="campo">
                        <label for="correo-login">Correo</label>
                        <div class="campo-icono">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            <input type="email" id="correo-login" name="correo" value="<?= e($viejo['correo_login'] ?? '') ?>" placeholder="Ej. hecmar@upve.edu.mx" autocomplete="email" required>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="password-login">Contraseña</label>
                        <div class="campo-icono">
                            <i class="fa-solid fa-key" aria-hidden="true"></i>
                            <input type="password" id="password-login" name="password" class="con-ojo" placeholder="Escribe tu contraseña" autocomplete="current-password" required>
                            <button type="button" class="btn-ver" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-enviar btn-login">
                        Entrar <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                    </button>

                    <p class="login-registro">
                        ¿No tienes cuenta? <a href="login.php?tab=registro" class="enlace-login" data-ir="registro">Regístrate</a>
                    </p>
                </form>

                <!-- ===== Formulario: registrarse ===== -->
                <form class="login-panel" id="formulario-registro" role="tabpanel" aria-labelledby="tab-registro" method="post" action="login.php?tab=registro" <?= $pestana === 'registro' ? '' : 'hidden' ?>>
                    <input type="hidden" name="accion" value="registro">
                    <input type="hidden" name="csrf" value="<?= e(token_csrf()) ?>">

                    <div class="campo">
                        <label for="nombre-registro">Nombre</label>
                        <div class="campo-icono">
                            <i class="fa-solid fa-user" aria-hidden="true"></i>
                            <input type="text" id="nombre-registro" name="nombre" value="<?= e($viejo['nombre'] ?? '') ?>" placeholder="Ej. Gael Renteria" autocomplete="name" maxlength="100" required>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="correo-registro">Correo</label>
                        <div class="campo-icono">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            <input type="email" id="correo-registro" name="correo" value="<?= e($viejo['correo_registro'] ?? '') ?>" placeholder="Ej. gael@gmail.com" autocomplete="email" maxlength="150" required>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="password-registro">Contraseña</label>
                        <div class="campo-icono">
                            <i class="fa-solid fa-key" aria-hidden="true"></i>
                            <input type="password" id="password-registro" name="password" class="con-ojo" placeholder="Minimo 8 caracteres" autocomplete="new-password" minlength="8" required>
                            <button type="button" class="btn-ver" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="confirmar-registro">Confirmar contraseña</label>
                        <div class="campo-icono">
                            <i class="fa-solid fa-lock" aria-hidden="true"></i>
                            <input type="password" id="confirmar-registro" name="confirmar" class="con-ojo" placeholder="Repite tu contraseña" autocomplete="new-password" minlength="8" required>
                            <button type="button" class="btn-ver" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-enviar btn-login">
                        Crear cuenta <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                    </button>

                    <p class="login-registro">
                        ¿Ya tienes cuenta? <a href="login.php" class="enlace-login" data-ir="login">Inicia sesión</a>
                    </p>
                </form>

                <!-- aviso de validacion del lado del cliente -->
                <p class="form-estado" id="login-estado" role="status" aria-live="polite"></p>

                <a href="index.php" class="login-regresar">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Regresar al portafolio
                </a>
            </div>

        </section>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="JS/login.js?v=3"></script>
</body>
</html>
