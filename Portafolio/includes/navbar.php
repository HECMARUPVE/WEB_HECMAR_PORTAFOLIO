<?php
// ===== Menu de navegacion (compartido por todas las paginas) =====
// $enIndex = true cuando se incluye desde index.php, para que los enlaces sean "#seccion".
$base    = !empty($enIndex) ? '' : 'index.php';
$usuario = usuario_actual();
?>
<header class="navbar">

    <!-- Logo -->
    <a href="<?= $base ?>#inicio" class="logo">HABC</a>

    <!-- Menu hamburguesa (☰ → ✕) -->
    <button class="hamburguesa" id="hamburguesa" aria-label="Abrir menu" aria-expanded="false" aria-controls="nav-menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <!-- Lista de navegacion -->
    <ul class="navmenu" id="nav-menu">
        <li><a href="<?= $base ?>#inicio">Inicio</a></li>
        <li><a href="<?= $base ?>#sobremi">Sobre mí</a></li>
        <li><a href="<?= $base ?>#Proyectos">Proyectos</a></li>
        <li><a href="<?= $base ?>#Habilidades">Habilidades</a></li>
        <li><a href="<?= $base ?>#Contacto">Contacto</a></li>

        <?php if ($usuario): ?>
            <?php if (es_admin()): ?>
                <li><a href="admin.php" class="nav-admin"<?= !empty($enAdmin) ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Admin</a></li>
            <?php endif; ?>
            <li><a href="perfil.php" class="nav-saludo" title="Mi perfil"<?= !empty($enPerfil) ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-circle-user" aria-hidden="true"></i> Hola, <?= e($usuario['nombre']) ?></a></li>
            <li><a href="logout.php?token=<?= e(token_csrf()) ?>" class="nav-login nav-logout"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Cerrar sesión</a></li>
        <?php else: ?>
            <li><a href="login.php" class="nav-login"<?= !empty($enLogin) ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Iniciar sesión</a></li>
        <?php endif; ?>
    </ul>

</header>
