<?php
// ===== Vista: panel de administracion (solo HTML) =====
// Los datos los prepara AdminControlador::panel(): $usuarios, $vista, $flash, $viejo, $roles,
// $csrf, $yo, contadores y paginacion. Aqui no hay SQL ni logica de negocio.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador | HABC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="CSS/style.css?v=5">
    <link rel="stylesheet" href="CSS/login.css?v=4">
    <link rel="stylesheet" href="CSS/admin.css?v=6">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="admin">
        <header class="admin-encabezado">
            <p class="contactoetiqueta">Panel</p>
            <h1 class="login-titulo">Administrar <span>usuarios</span></h1>
            <ul class="admin-resumen">
                <li><strong id="cuenta-total"><?= $totalGlobal ?></strong> registrados</li>
                <li><strong id="cuenta-activos"><?= $activos ?></strong> activos</li>
                <li><strong id="cuenta-inactivos"><?= $totalGlobal - $activos ?></strong> desactivados</li>
            </ul>
        </header>

        <!-- avisos: los de PHP vienen aqui; el switch (fetch) escribe en este mismo lugar -->
        <div id="avisos" aria-live="polite">
            <?php if ($flash): ?>
                <div class="admin-aviso <?= $flash['tipo'] === 'exito' ? 'exito' : 'error' ?>" role="<?= $flash['tipo'] === 'exito' ? 'status' : 'alert' ?>">
                    <?php foreach ($flash['mensajes'] as $m): ?>
                        <p><i class="fa-solid <?= $flash['tipo'] === 'exito' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>" aria-hidden="true"></i> <?= e($m) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="admin-grid">

            <!-- ===== Izquierda: formulario para agregar usuario ===== -->
            <form class="contacto-form admin-form" method="post" action="admin.php" autocomplete="off">
                <h2 class="contacto-subtitulo"><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Registrar usuario</h2>
                <input type="hidden" name="accion" value="crear">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="vista" value="<?= e($vistaQuery) ?>">

                <div class="campo">
                    <label for="nuevo-nombre">Nombre</label>
                    <div class="campo-icono">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                        <input type="text" id="nuevo-nombre" name="nombre" value="<?= e($viejo['nombre'] ?? '') ?>" placeholder="Ej. Gael Renteria" maxlength="100" required>
                    </div>
                </div>

                <div class="campo">
                    <label for="nuevo-correo">Usuario (correo)</label>
                    <div class="campo-icono">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <input type="email" id="nuevo-correo" name="correo" value="<?= e($viejo['correo'] ?? '') ?>" placeholder="Ej. gael@gmail.com" maxlength="150" required>
                    </div>
                </div>

                <div class="campo">
                    <label for="nuevo-password">Contraseña</label>
                    <div class="campo-icono">
                        <i class="fa-solid fa-key" aria-hidden="true"></i>
                        <input type="password" id="nuevo-password" name="password" class="con-ojo" placeholder="Minimo 8 caracteres" minlength="8" autocomplete="new-password" required>
                        <button type="button" class="btn-ver" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="admin-fila">
                    <div class="campo">
                        <label for="nuevo-rol">Rol</label>
                        <select id="nuevo-rol" name="id_rol">
                            <?php foreach ($roles as $num => $nombreRol): ?>
                                <option value="<?= $num ?>" <?= (int) ($viejo['rol'] ?? 2) === $num ? 'selected' : '' ?>><?= $num ?> - <?= e($nombreRol) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="nuevo-estado">Estado</label>
                        <select id="nuevo-estado" name="estado">
                            <option value="1" <?= (int) ($viejo['estado'] ?? 1) === 1 ? 'selected' : '' ?>>Activo</option>
                            <option value="0" <?= (int) ($viejo['estado'] ?? 1) === 0 ? 'selected' : '' ?>>Desactivado</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-enviar btn-login">
                    Registrar <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                </button>
            </form>

            <!-- ===== Derecha: tabla de usuarios ===== -->
            <section class="contacto-info admin-tabla-tarjeta" aria-labelledby="titulo-tabla">
                <div class="admin-tabla-cabecera">
                    <h2 class="contacto-subtitulo" id="titulo-tabla"><i class="fa-solid fa-users" aria-hidden="true"></i> Usuarios registrados</h2>
                    <!-- busqueda en el servidor: busca en todos los usuarios, no solo en esta pagina -->
                    <form class="admin-filtros" method="get" action="admin.php" role="search">
                        <div class="campo-icono admin-buscar">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                            <input type="search" id="buscar" name="q" value="<?= e($vista['q']) ?>" placeholder="Buscar nombre, correo o ID" aria-label="Buscar usuario" maxlength="100">
                        </div>
                    </form>
                </div>

                <div class="admin-tabla-scroll">
                    <table class="admin-tabla">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Usuario</th>
                                <th scope="col">ID rol</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$usuarios): ?>
                                <tr><td colspan="6" class="admin-vacio">
                                    <?php if ($vista['q'] !== ''): ?>
                                        Ningun usuario coincide con "<?= e($vista['q']) ?>". <a href="<?= e(AdminControlador::url($vista, ['q' => '', 'pagina' => 1])) ?>">Ver todos</a>
                                    <?php else: ?>
                                        Aun no hay usuarios registrados.
                                    <?php endif; ?>
                                </td></tr>
                            <?php endif; ?>

                            <?php foreach ($usuarios as $u):
                                $uid    = (int) $u['id'];
                                $rol    = (int) $u['id_rol'];
                                $activo = (int) $u['estado'] === 1;
                                $soyYo  = $uid === $yo;
                            ?>
                                <tr class="<?= $activo ? '' : 'inactivo' ?>">
                                    <td data-label="ID"><?= $uid ?></td>
                                    <td data-label="Nombre">
                                        <?= e($u['nombre']) ?>
                                        <?php if ($soyYo): ?><span class="etiqueta-yo">Tú</span><?php endif; ?>
                                    </td>
                                    <td data-label="Usuario" class="admin-correo"><?= e($u['correo']) ?></td>
                                    <td data-label="ID rol">
                                        <span class="pill rol-<?= $rol ?>"><?= $rol ?> · <?= $rol === 1 ? 'Admin' : 'Estándar' ?></span>
                                    </td>
                                    <td data-label="Estado">
                                        <!-- switch: al hacer clic cambia entre activo y desactivado -->
                                        <form method="post" action="admin.php" class="form-switch">
                                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                            <input type="hidden" name="vista" value="<?= e($vistaQuery) ?>">
                                            <input type="hidden" name="accion" value="estado">
                                            <input type="hidden" name="id" value="<?= $uid ?>">
                                            <button type="submit" class="switch" role="switch"
                                                aria-checked="<?= $activo ? 'true' : 'false' ?>"
                                                aria-label="Cuenta de <?= e($u['nombre']) ?> habilitada"
                                                title="<?= $soyYo ? 'No puedes desactivar tu propia cuenta' : ($activo ? 'Clic para desactivar' : 'Clic para activar') ?>"
                                                <?= $soyYo ? 'disabled' : '' ?>>
                                                <span class="switch-bola" aria-hidden="true"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td data-label="Acciones">
                                        <div class="admin-acciones">
                                            <!-- editar: abre la ventana con los datos -->
                                            <button type="button" class="btn-accion editar" title="Editar"
                                                data-id="<?= $uid ?>"
                                                data-nombre="<?= e($u['nombre']) ?>"
                                                data-correo="<?= e($u['correo']) ?>"
                                                data-rol="<?= $rol ?>"
                                                data-yo="<?= $soyYo ? '1' : '0' ?>">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i> <span>Editar</span>
                                            </button>

                                            <!-- eliminar (pide confirmacion) -->
                                            <form method="post" action="admin.php" class="form-eliminar" data-nombre="<?= e($u['nombre']) ?>">
                                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                                <input type="hidden" name="vista" value="<?= e($vistaQuery) ?>">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id" value="<?= $uid ?>">
                                                <button type="submit" class="btn-accion eliminar"
                                                    <?= $soyYo ? 'disabled title="No puedes eliminar tu propia cuenta"' : 'title="Eliminar"' ?>>
                                                    <i class="fa-solid fa-trash" aria-hidden="true"></i> <span>Eliminar</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- ===== Paginacion ===== -->
                <?php if ($totalFiltrado > 0): ?>
                    <div class="admin-paginacion">
                        <p class="admin-pag-info">
                            Mostrando <strong><?= $desde ?></strong>–<strong><?= $hasta ?></strong> de <strong><?= $totalFiltrado ?></strong>
                            <?= $vista['q'] !== '' ? 'resultados' : 'usuarios' ?>
                        </p>

                        <?php if ($totalPaginas > 1): ?>
                            <nav class="paginas" aria-label="Paginacion de usuarios">
                                <?php $pag = $vista['pagina']; ?>

                                <?php if ($pag > 1): ?>
                                    <a class="pagina flecha" href="<?= e(AdminControlador::url($vista, ['pagina' => $pag - 1])) ?>" aria-label="Pagina anterior"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
                                <?php else: ?>
                                    <span class="pagina flecha deshabilitada" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
                                <?php endif; ?>

                                <?php foreach ($paginas as $p): ?>
                                    <?php if ($p === '…'): ?>
                                        <span class="pagina puntos" aria-hidden="true">…</span>
                                    <?php elseif ($p === $pag): ?>
                                        <span class="pagina actual" aria-current="page"><?= $p ?></span>
                                    <?php else: ?>
                                        <a class="pagina" href="<?= e(AdminControlador::url($vista, ['pagina' => $p])) ?>" aria-label="Pagina <?= $p ?>"><?= $p ?></a>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <?php if ($pag < $totalPaginas): ?>
                                    <a class="pagina flecha" href="<?= e(AdminControlador::url($vista, ['pagina' => $pag + 1])) ?>" aria-label="Pagina siguiente"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
                                <?php else: ?>
                                    <span class="pagina flecha deshabilitada" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
                                <?php endif; ?>
                            </nav>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <!-- ===== Ventana para editar datos ===== -->
    <dialog class="admin-modal contacto-form" id="modal-editar" aria-labelledby="titulo-editar">
        <form method="post" action="admin.php" class="login-panel" autocomplete="off">
            <h2 class="contacto-subtitulo" id="titulo-editar"><i class="fa-solid fa-pen" aria-hidden="true"></i> Editar usuario <span id="editar-id-texto"></span></h2>
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="vista" value="<?= e($vistaQuery) ?>">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" id="editar-id">

            <div class="campo">
                <label for="editar-nombre">Nombre</label>
                <div class="campo-icono">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <input type="text" id="editar-nombre" name="nombre" maxlength="100" required>
                </div>
            </div>

            <div class="campo">
                <label for="editar-correo">Usuario (correo)</label>
                <div class="campo-icono">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <input type="email" id="editar-correo" name="correo" maxlength="150" required>
                </div>
            </div>

            <div class="campo">
                <label for="editar-password">Nueva contraseña</label>
                <div class="campo-icono">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="password" id="editar-password" name="password" class="con-ojo" placeholder="Dejala vacia para no cambiarla" minlength="8" autocomplete="new-password">
                    <button type="button" class="btn-ver" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="campo">
                <label for="editar-rol">Rol</label>
                <select id="editar-rol" name="id_rol">
                    <?php foreach ($roles as $num => $nombreRol): ?>
                        <option value="<?= $num ?>"><?= $num ?> - <?= e($nombreRol) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="admin-nota" id="nota-rol" hidden>No puedes quitarte el rol de administrador.</small>
            </div>

            <div class="admin-modal-botones">
                <button type="button" class="btn-accion cancelar" id="cerrar-modal">Cancelar</button>
                <button type="submit" class="btn-enviar">Guardar <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i></button>
            </div>
        </form>
    </dialog>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="JS/admin.js?v=4"></script>
</body>
</html>
