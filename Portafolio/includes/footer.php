<?php
// ===== Pie de pagina (compartido por todas las paginas) =====
$base = !empty($enIndex) ? '' : 'index.php';
?>
<footer class="footer">
    <div class="footer-contenedor">

        <!-- Columna 1: nombre y redes sociales -->
        <div class="footer-columna">
            <h3 class="footer-titulo">Hecmar Bojorquez</h3>
            <p class="footer-texto">Sigueme y conoce mas de mis proyectos y actividades.</p>
            <div class="inicioredes footer-iconos">
                <a class="red-social" href="https://www.instagram.com/hecmar_arnoldo07/" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram">
                    <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                </a>
                <a class="red-social" href="https://web.facebook.com/hecmararnoldo.bojorquezcervantes?locale=es_LA" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook">
                    <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                </a>
                <a class="red-social" href="https://x.com/iniciarsesion?lang=es" target="_blank" rel="noopener" aria-label="Twitter" title="Twitter">
                    <i class="fa-brands fa-twitter" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <!-- Columna 2: enlaces rapidos -->
        <div class="footer-columna">
            <h3 class="footer-titulo">Enlaces rápidos</h3>
            <ul class="footer-enlaces">
                <li><a href="<?= $base ?>#inicio">Inicio</a></li>
                <li><a href="<?= $base ?>#sobremi">Sobre mí</a></li>
                <li><a href="<?= $base ?>#Proyectos">Proyectos</a></li>
                <li><a href="<?= $base ?>#Habilidades">Habilidades</a></li>
                <li><a href="<?= $base ?>#Contacto">Contacto</a></li>
            </ul>
        </div>

        <!-- Columna 3: correo y celular -->
        <div class="footer-columna">
            <h3 class="footer-titulo">Contacto</h3>
            <p class="footer-nombre">Hecmar Arnoldo Bojorquez Cervantes</p>
            <ul class="footer-lista">
                <li>
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <a href="mailto:250020094@upve.edu.mx">250020094@upve.edu.mx</a>
                </li>
                <li>
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <a href="tel:+526731141333">+52 673 114 1333</a>
                </li>
            </ul>
        </div>

        <!-- Columna 4: mapa de ubicacion -->
        <div class="footer-columna">
            <h3 class="footer-titulo">Ubicacion</h3>
            <div class="footer-mapa">
                <iframe
                    src="https://maps.google.com/maps?q=Adolfo%20Ruiz%20Cortines%2069%2C%20La%20Reforma%2C%20Angostura%2C%20Sinaloa%2C%20Mexico&z=15&output=embed"
                    title="Mapa de ubicacion: La Reforma, Angostura, Sinaloa"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <a class="footer-enlace-mapa" href="https://maps.app.goo.gl/kHL3LVF4NxYvqmCh" target="_blank" rel="noopener">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Abrir en Google Maps
            </a>
        </div>

    </div>

    <div class="footer-inferior">
        <p>&copy; <?= date('Y') ?> Hecmar Arnoldo Bojorquez Cervantes. Todos los derechos reservados.</p>
    </div>
</footer>
