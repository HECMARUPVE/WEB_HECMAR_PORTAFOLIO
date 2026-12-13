<?php
require __DIR__ . '/includes/middleware.php';
verificar_sesion();   // ruta publica: si la cuenta fue desactivada, cierra su sesion
$proyectos = require __DIR__ . '/includes/proyectos.php';
$enIndex   = true;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio web</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="CSS/style.css?v=5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main>
        <section id="inicio" class="inicio">
            <div class="iniciocontenido">
                <p class="inicioetiqueta">Portafolio Personal</p>
                <h1 class="iniciotitulo">Hola, Soy <span>Hecmar</span></h1>
                <p class="iniciotexto">Estudiante de ingeneria en tecnologias de la informacion e innovacion digital y me interesa el analisis en software, la interfas del usuario y base de datos. En este espacio comparto mis proyectos, actividades y todo lo que voy aprendiendo en el camino.</p>
                <?php if (hay_sesion()): ?>
                    <!-- con sesion: abre la vista previa del CV en una ventana flotante -->
                    <button type="button" class="botoninicio" id="btn-cv" aria-haspopup="dialog" aria-controls="modal-cv">Más información</button>
                <?php else: ?>
                    <!-- sin sesion: boton gris bloqueado, el CV no se puede ver -->
                    <button type="button" class="botoninicio bloqueado" disabled aria-describedby="aviso-cv">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i> Más información
                    </button>
                    <p class="aviso-cv" id="aviso-cv"><a href="login.php">Inicia sesión</a> para ver mi CV</p>
                <?php endif; ?>

            </div>
            <div class="iniciofoto">
                <img src="Imagenes/WhatsApp Image 2026-10-04 at 22.33.34.jpeg" alt="Foto de Hecmar">

                <!-- Figuras flotantes de tecnologia -->
                <span class="figura figura1"><i class="fa-solid fa-code" aria-hidden="true"></i></span>
                <span class="figura figura2"><i class="fa-solid fa-database" aria-hidden="true"></i></span>
                <span class="figura figura3"><i class="fa-brands fa-html5" aria-hidden="true"></i></span>
                <span class="figura figura4"><i class="fa-brands fa-css3-alt" aria-hidden="true"></i></span>
                <span class="figura figura5"><i class="fa-brands fa-js" aria-hidden="true"></i></span>
                <span class="figura figura6"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span>
                <span class="figura figura7"><i class="fa-brands fa-python" aria-hidden="true"></i></span>
                <span class="figura figura8"><i class="fa-brands fa-github" aria-hidden="true"></i></span>
            </div>

        </section>
        <section id="sobremi" class="sobremi">
            <p class="sobremietiqueta">Conoceme</p>
            <h2 class="sobremititulo">Sobre <span>Mi</span></h2>

            <!-- Tarjeta flotante -->
            <div class="tarjeta">
                <ul class="tarjetalista">
                    <li>
                        <span class="sticker sticker-edad"><i class="fa-solid fa-cake-candles" aria-hidden="true"></i></span>
                        <div>
                            <strong>19 años</strong>
                            <small>Edad</small>
                        </div>
                    </li>
                    <li>
                        <span class="sticker sticker-ti"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></span>
                        <div>
                            <strong>Estudiante de TI</strong>
                            <small>Tecnologias de la informacion</small>
                        </div>
                    </li>
                    <li>
                        <span class="sticker sticker-karate"><i class="fa-solid fa-hand-fist" aria-hidden="true"></i></span>
                        <div>
                            <strong>Karate Do</strong>
                            <small>Deportista de alto rendimiento</small>
                        </div>
                    </li>
                    <li>
                        <span class="sticker sticker-psico"><i class="fa-solid fa-brain" aria-hidden="true"></i></span>
                        <div>
                            <strong>Psicologia</strong>
                            <small>Estudiante</small>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Descripcion -->
            <div class="sobremitexto">
                <p>Me apasiona entender como funciona el software desde adentro. Disfruto el <strong>analisis de software</strong>: estudiar un problema, descomponerlo y encontrar la mejor forma de resolverlo. Me gusta la <strong>creacion de requerimientos</strong>, porque es donde las ideas se convierten en un plan claro que todo el equipo puede seguir.</p>
                <p>Tambien me encanta el diseño de <strong>interfaces de usuario</strong>: crear vistas limpias, intuitivas y agradables, y darles <strong>interactividad</strong> para que cada persona tenga una experiencia facil y fluida.</p>

                <div class="intereses">
                    <span class="interes"><i class="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i> Analisis de software</span>
                    <span class="interes"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Requerimientos</span>
                    <span class="interes"><i class="fa-solid fa-pen-ruler" aria-hidden="true"></i> Interfaces de usuario</span>
                    <span class="interes"><i class="fa-solid fa-hand-pointer" aria-hidden="true"></i> Interactividad</span>
                </div>
            </div>
        </section>
        <section id="Proyectos" class="Actividad">
            <p class="actividadetiqueta">Mi trabajo</p>
            <h2 class="actividadtitulo">Mis <span>Proyectos</span></h2>

            <?php if (!hay_sesion()): ?>
                <p class="aviso-sesion"><i class="fa-solid fa-lock" aria-hidden="true"></i> <a href="login.php">Inicia sesión</a> para descargar los proyectos.</p>
            <?php endif; ?>

            <div class="actividades-grid">
                <?php foreach ($proyectos as $id => $p):
                    $tipo = strtoupper(pathinfo($p['archivo'], PATHINFO_EXTENSION)); ?>
                <article class="actividad-tarjeta">
                    <div class="tarjeta-interior">

                        <!-- Cara frontal -->
                        <div class="cara cara-frontal">
                            <h3 class="cara-titulo"><?= e($p['titulo']) ?></h3>
                            <div class="cara-imagen">
                                <img src="<?= e($p['imagen']) ?>" alt="<?= e($p['alt']) ?>" loading="lazy">
                            </div>
                            <p class="cara-descripcion"><?= e($p['descripcion']) ?></p>
                            <button type="button" class="btn-info">Mas informacion <i class="fa-solid fa-rotate"></i></button>

                            <?php if (hay_sesion()): ?>
                                <a href="descargar.php?id=<?= $id ?>" class="btn-descargar">
                                    <i class="fa-solid fa-download" aria-hidden="true"></i> Descargar
                                </a>
                            <?php else: ?>
                                <button type="button" class="btn-descargar bloqueado" disabled aria-describedby="aviso-<?= $id ?>">
                                    <i class="fa-solid fa-lock" aria-hidden="true"></i> Descargar
                                </button>
                                <p class="aviso-descarga" id="aviso-<?= $id ?>">Inicia sesión para descargar</p>
                            <?php endif; ?>
                        </div>

                        <!-- Cara trasera -->
                        <div class="cara cara-trasera">
                            <h3 class="cara-titulo"><?= e($p['titulo']) ?></h3>
                            <p class="cara-detalle"><?= e($p['detalle']) ?></p>
                            <ul class="cara-datos">
                                <li><i class="fa-solid fa-calendar"></i> <?= e($p['fecha']) ?></li>
                                <li><i class="fa-solid fa-file"></i> <?= e($tipo) ?></li>
                            </ul>
                            <button type="button" class="btn-regresar"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                        </div>

                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if (hay_sesion()): ?>
        <!-- Ventana flotante con la vista previa del CV (solo para ver, sin descargar) -->
        <dialog id="modal-cv" class="modal-cv" aria-labelledby="modal-cv-titulo">
            <div class="modal-cv-barra">
                <h3 id="modal-cv-titulo"><i class="fa-solid fa-file-lines" aria-hidden="true"></i> Curriculum Vitae</h3>
                <button type="button" class="modal-cv-cerrar" id="cerrar-cv" aria-label="Cerrar vista previa">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <!-- PDF.js dibuja aqui cada pagina del CV como imagen -->
            <div class="modal-cv-visor" id="visor-cv" data-src="cv.php">
                <p class="modal-cv-cargando"><i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Cargando curriculum...</p>
            </div>
        </dialog>
        <?php endif; ?>

<section id="Habilidades" class="Habilidades">
            <p class="habilidadesetiqueta">Mis habilidades</p>
        <div class="desarrollo-web">
            <h3>Desarrollo Web</h3>

            <p>HTML <span>95%</span></p>
            <div class="barra">
                <div class="progreso html" data-porcentaje="95"></div>
            </div>

            <p>CSS <span>80%</span></p>
            <div class="barra">
                <div class="progreso css" data-porcentaje="80"></div>
            </div>

            <p>JavaScript <span>70%</span></p>
            <div class="barra">
                <div class="progreso js" data-porcentaje="70"></div>
            </div>

            <p>IA <span>100%</span></p>
            <div class="barra">
                <div class="progreso ia" data-porcentaje="100"></div>
            </div>

            <p>SQL <span>90%</span></p>
            <div class="barra">
                <div class="progreso sql" data-porcentaje="90"></div>
            </div>
        </div>

            <div class="Habilidades-Blandas">
                <h3>Habilidades Blandas</h3>
                <p>Comunicación efectiva <span>100%</span></p>
                <div class="barra">
                    <div class="progreso comunicacion" data-porcentaje="100"></div>
                </div>
                <p>Trabajo en equipo <span>95%</span></p>
                <div class="barra">
                    <div class="progreso equipo" data-porcentaje="95"></div>
                </div>
                <p>Resolución de problemas <span>100%</span></p>
                <div class="barra">
                    <div class="progreso resolucion" data-porcentaje="100"></div>
                </div>
                <p>Liderazgo En Proyectos <span>100%</span></p>
                <div class="barra">
                    <div class="progreso liderazgo" data-porcentaje="100"></div>
                </div>
                <p>Pensamiento Crítico <span>100%</span></p>
                <div class="barra">
                    <div class="progreso pensamiento" data-porcentaje="100"></div>
                </div>
            </div>

        </section>
        <section id="Contacto" class="Contacto">
            <p class="contactoetiqueta">Hablemos</p>
            <h2 class="titulo-contacto">Mi <span>Contacto</span></h2>

            <!-- Contenedor de dos columnas: datos a la izquierda, formulario a la derecha -->
            <div class="contacto-contenedor">

                <!-- ===== Columna 1: datos de contacto ===== -->
                <div class="contacto-info">
                    <h3 class="contacto-subtitulo">Datos de contacto</h3>

                    <ul class="contacto-lista">
                        <li>
                            <span class="sticker sticker-ubicacion"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                            <div>
                                <strong class="ubicacion">Ubicacion</strong>
                                <p class="domicilio">Adolfo Ruiz Cortines #69, La Reforma Angostura, Sinaloa, Mexico.</p>
                            </div>
                        </li>
                        <li>
                            <span class="sticker sticker-email"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                            <div>
                                <strong class="email">Email</strong>
                                <p class="email-inst"><a href="mailto:250020094@upve.edu.mx">250020094@upve.edu.mx</a></p>
                            </div>
                        </li>
                        <li>
                            <span class="sticker sticker-celular"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                            <div>
                                <strong class="celular">Celular</strong>
                                <p class="cel-num"><a href="tel:+526731141333">+52 673 114 1333</a></p>
                            </div>
                        </li>
                    </ul>

                    <strong class="redes-sociales">Redes Sociales</strong>
                    <div class="inicioredes">
                        <a class="red-social" href="https://www.instagram.com/hecmar_arnoldo07/" aria-label="Instagram" title="Instagram">
                            <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                        </a>
                        <a class="red-social" href="https://web.facebook.com/hecmararnoldo.bojorquezcervantes?locale=es_LA" aria-label="Facebook" title="Facebook">
                            <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a class="red-social" href="https://x.com/iniciarsesion?lang=es" aria-label="Twitter" title="Twitter">
                            <i class="fa-brands fa-twitter" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- ===== Columna 2: formulario ===== -->
                <form class="contacto-form" id="formulario-contacto" action="#" method="post">
                    <h3 class="titulo-contactame">Contactame</h3>

                    <!-- cada campo: etiqueta + input enlazados por "for" e "id" -->
                    <div class="campo">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej. Gael Renteria" required>
                    </div>

                    <div class="campo">
                        <label for="email">Correo</label>
                        <input type="email" id="email" name="email" placeholder="Ej. gael@gmail.com" required>
                    </div>

                    <div class="campo">
                        <label for="asunto">Asunto</label>
                        <input type="text" id="asunto" name="asunto" placeholder="Ej. Reunion Presencial">
                    </div>

                    <div class="campo">
                        <label for="mensaje">Mensaje</label>
                        <textarea name="mensaje" id="mensaje" rows="5" placeholder="Escribe tu mensaje." required></textarea>
                    </div>

                    <button type="submit" class="btn-enviar" id="btn-enviar">Enviar mensaje <i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button>

                    <!-- aqui aparece el aviso de enviado o de error -->
                    <p class="form-estado" id="form-estado" role="status" aria-live="polite"></p>
                </form>

            </div>
        </section>

    </main>

    <!-- ===== Footer: redes | datos | ubicacion ===== -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- Libreria de EmailJS: debe cargarse antes de script.js -->
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@5.0.3/dist/email.min.js"></script>
    <!-- PDF.js: muestra el CV sin barra de descarga -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="JS/script.js?v=3"></script>
</body>
</html>