<?php
require_once __DIR__ . '/admin/bd.php';

/** Safe HTML output helper. */
function h(?string $v): string {
    return htmlspecialchars($v ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Safe URL helper — returns '#' if the stored URL is not valid. */
function safe_url(?string $v): string {
    if (!is_string($v) || $v === '') {
        return '#';
    }
    $v = trim($v);
    return filter_var($v, FILTER_VALIDATE_URL) ? $v : '#';
}

/** Pull a configuration value by position index, with a fallback. */
function cfg(array $configs, int $index, string $fallback = ''): string {
    return $configs[$index]['valor'] ?? $fallback;
}

$sentencia = $conexion->prepare('SELECT * FROM `tbl_servicios`');
$sentencia->execute();
$lista_servicios = $sentencia->fetchAll(PDO::FETCH_ASSOC);

$sentencia = $conexion->prepare('SELECT * FROM `tbl_portafolio`');
$sentencia->execute();
$lista_portfolio = $sentencia->fetchAll(PDO::FETCH_ASSOC);

$sentencia = $conexion->prepare('SELECT * FROM `tbl_entradas`');
$sentencia->execute();
$lista_entradas = $sentencia->fetchAll(PDO::FETCH_ASSOC);

$sentencia = $conexion->prepare('SELECT * FROM `tbl_equipo`');
$sentencia->execute();
$lista_equipo = $sentencia->fetchAll(PDO::FETCH_ASSOC);

$sentencia = $conexion->prepare('SELECT * FROM `tbl_configuraciones`');
$sentencia->execute();
$lista_configuraciones = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Cempasúchil — experiencia interactiva basada en la leyenda mexicana de la flor de cempasúchil. Proyecto estudiantil independiente realizado en colaboración con la Escuela de Artes Plásticas y Audiovisuales (ARPA) de la BUAP." />
        <meta name="author" content="Equipo Cempasúchil" />
        <meta name="keywords" content="Cempasúchil, Día de Muertos, videojuego, arte digital, leyenda mexicana, proyecto estudiantil" />
        <meta name="theme-color" content="#ff8000" />

        <!-- Open Graph / social sharing -->
        <meta property="og:title" content="Cempasúchil" />
        <meta property="og:description" content="Experiencia interactiva basada en la leyenda de la flor de cempasúchil." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="assets/img/TituloSolo.png" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Cempasúchil" />
        <meta name="twitter:description" content="Experiencia interactiva basada en la leyenda de la flor de cempasúchil." />

        <title>Cempasúchil</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link rel="apple-touch-icon" href="assets/img/TituloSolo.png" />

        <!-- Font Awesome icons -->
        <script src="https://use.fontawesome.com/releases/v6.5.2/js/all.js" crossorigin="anonymous" defer></script>
        <!-- Google fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&amp;family=Roboto+Slab:100,300,400,700&amp;display=swap" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap) -->
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/custom.css" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="#page-top">
                    <img src="assets/img/TituloSolo.png" alt="Cempasúchil — ir al inicio" class="brand-logo" />
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Abrir navegación">
                    Menu
                    <i class="fas fa-bars ms-1" aria-hidden="true"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#compatibilidad">Compatibilidad</a></li>
                        <li class="nav-item"><a class="nav-link" href="#portfolio">Historia</a></li>
                        <li class="nav-item"><a class="nav-link" href="#personajes">Personajes</a></li>
                        <li class="nav-item"><a class="nav-link" href="#equipo">Equipo</a></li>
                        <li class="nav-item"><a class="nav-link" href="#evento">Eventos</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Masthead -->
        <header class="masthead">
            <div class="container">
                <div class="masthead-subheading"><?php echo h(cfg($lista_configuraciones, 0, 'Bienvenido a Cempasúchil')); ?></div>
                <div class="masthead-heading text-uppercase"><?php echo h(cfg($lista_configuraciones, 1)); ?></div>
                <a class="btn btn-primary btn-xl text-uppercase" href="#<?php echo h(cfg($lista_configuraciones, 3, 'compatibilidad')); ?>">
                    <?php echo h(cfg($lista_configuraciones, 2, 'Leer más')); ?>
                </a>
            </div>
        </header>

        <!-- Trailer -->
        <section class="page-section" id="trailer">
            <div class="container text-center">
                <div class="row justify-content-center align-items-center g-4">
                    <div class="col-lg-6">
                        <div class="video-responsive mx-auto">
                            <video muted loop playsinline controls preload="metadata" poster="assets/img/TituloSolo.png" aria-label="Trailer del videojuego Cempasúchil">
                                <source src="assets/img/video/3.mp4" type="video/mp4">
                                <source src="assets/img/video/3.webm" type="video/webm">
                                Tu navegador no soporta la reproducción de video HTML5.
                            </video>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="assets/img/qr/qr.png" alt="Código QR para jugar Cempasúchil en línea" class="img-fluid qr-image" loading="lazy" />
                        <div>
                            <a class="btn-play" href="https://galeria.arpa.buap.mx/cempasuchil/" target="_blank" rel="noopener noreferrer">
                                Juega ya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section class="page-section" id="compatibilidad">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase"><?php echo h(cfg($lista_configuraciones, 4, 'Compatibilidad')); ?></h2>
                    <p class="section-subheading text-muted"><?php echo h(cfg($lista_configuraciones, 5)); ?></p>
                </div>
                <div class="row text-center section-spacer">
                <?php foreach ($lista_servicios as $registros): ?>
                    <div class="col-md-4 mb-4">
                        <span class="fa-stack fa-4x">
                            <i class="fas fa-circle fa-stack-2x text-primary" aria-hidden="true"></i>
                            <i class="fas <?php echo h($registros['icono']); ?> fa-stack-1x fa-inverse" aria-hidden="true"></i>
                        </span>
                        <h4 class="my-3"><?php echo h($registros['titulo']); ?></h4>
                        <p class="text-muted"><?php echo h($registros['descripcion']); ?></p>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Portfolio -->
        <section class="page-section bg-light" id="portfolio">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase"><?php echo h(cfg($lista_configuraciones, 6, 'Historia')); ?></h2>
                    <p class="section-subheading text-muted"><?php echo h(cfg($lista_configuraciones, 7)); ?></p>
                </div>
                <div class="row section-spacer">
                <?php foreach ($lista_portfolio as $registros): ?>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal<?php echo (int) $registros['ID']; ?>">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x" aria-hidden="true"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/portfolio/<?php echo h($registros['imagen']); ?>"
                                     alt="<?php echo h($registros['titulo']); ?>" loading="lazy" />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading"><?php echo h($registros['titulo']); ?></div>
                                <div class="portfolio-caption-subheading text-muted"><?php echo h($registros['subtitulo']); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-modal modal fade" id="portfolioModal<?php echo (int) $registros['ID']; ?>" tabindex="-1" role="dialog" aria-hidden="true" aria-labelledby="portfolioModalLabel<?php echo (int) $registros['ID']; ?>">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="close-modal" data-bs-dismiss="modal" aria-label="Cerrar">
                                    <img src="assets/img/close-icon.svg" alt="" aria-hidden="true" />
                                </div>
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="modal-body">
                                                <h2 class="text-uppercase" id="portfolioModalLabel<?php echo (int) $registros['ID']; ?>">
                                                    <?php echo h($registros['titulo']); ?>
                                                </h2>
                                                <p class="item-intro text-muted"><?php echo h($registros['subtitulo']); ?></p>
                                                <img class="img-fluid d-block mx-auto"
                                                     src="assets/img/portfolio/<?php echo h($registros['imagen']); ?>"
                                                     alt="<?php echo h($registros['titulo']); ?>" loading="lazy" />
                                                <p><?php echo nl2br(h($registros['descripcion'])); ?></p>
                                                <?php if (!empty($registros['url'])): ?>
                                                    <p>
                                                        <span class="subheading-small">Para más información:</span>
                                                        <a href="<?php echo h(safe_url($registros['url'])); ?>"
                                                           class="text-link-muted"
                                                           target="_blank" rel="noopener noreferrer">haz clic aquí</a>
                                                    </p>
                                                <?php endif; ?>
                                                <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                                    <i class="fas fa-xmark me-1" aria-hidden="true"></i>
                                                    Cerrar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Personajes -->
        <section class="page-section" id="personajes">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase"><?php echo h(cfg($lista_configuraciones, 8, 'Personajes')); ?></h2>
                </div>
                <ul class="timeline section-spacer">
                    <?php $contador = 1; foreach ($lista_entradas as $registros): ?>
                        <li <?php echo (($contador % 2) === 0) ? 'class="timeline-inverted"' : ''; ?>>
                            <div class="timeline-image">
                                <img class="rounded-circle img-fluid"
                                     src="assets/img/about/<?php echo h($registros['imagen']); ?>"
                                     alt="Retrato de <?php echo h($registros['titulo']); ?>" loading="lazy" />
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <h4 class="subheading"><?php echo h($registros['titulo']); ?></h4>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?php echo h($registros['descripcion']); ?></p>
                                </div>
                            </div>
                        </li>
                    <?php $contador++; endforeach; ?>
                </ul>
            </div>
        </section>

        <!-- Evento -->
        <section class="page-section bg-light" id="evento">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Eventos</h2>
                </div>
                <div class="row justify-content-center section-spacer">
                    <div class="col-12 mb-4 text-center">
                        <div class="evento-item">
                            <img src="assets/img/evento/evento-2023.jpg"
                                 alt="Sede del evento en el centro histórico de Puebla, octubre de 2023"
                                 class="evento-img img-fluid"
                                 loading="lazy" />
                            <div class="evento-caption mt-3">
                                <h4 class="subheading">Demencia, delirio y sueños muertos: exposición colectiva y ofrenda</h4>
                                <div class="evento-caption-subheading text-muted">27 de Octubre de 2023</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Equipo -->
        <section class="page-section bg-light" id="equipo">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase"><?php echo h(cfg($lista_configuraciones, 11, 'Nuestro equipo')); ?></h2>
                    <h3 class="section-subheading text-muted"><?php echo h(cfg($lista_configuraciones, 12)); ?></h3>
                </div>
                <div class="row section-spacer">
                    <?php foreach ($lista_equipo as $registros): ?>
                        <div class="col-lg-4 mb-4 text-center">
                            <div class="team-member">
                                <img class="mx-auto rounded-circle"
                                     src="assets/img/team/<?php echo h($registros['imagen']); ?>"
                                     alt="<?php echo h($registros['nombrecompleto']); ?>"
                                     loading="lazy" />
                                <h4><?php echo h($registros['nombrecompleto']); ?></h4>
                                <p class="text-muted text-small"><?php echo h($registros['puesto']); ?></p>
                                <?php if (!empty($registros['artstation'])): ?>
                                    <a class="btn btn-dark btn-social mx-2"
                                       href="<?php echo h(safe_url($registros['artstation'])); ?>"
                                       target="_blank" rel="noopener noreferrer"
                                       aria-label="Perfil X / ArtStation del área de <?php echo h($registros['nombrecompleto']); ?>">
                                        <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($registros['facebook'])): ?>
                                    <a class="btn btn-dark btn-social mx-2"
                                       href="<?php echo h(safe_url($registros['facebook'])); ?>"
                                       target="_blank" rel="noopener noreferrer"
                                       aria-label="Perfil del área de Facebook del área de <?php echo h($registros['nombrecompleto']); ?>">
                                        <i class="fa-brands fa-facebook" aria-hidden="true"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($registros['instagram'])): ?>
                                    <a class="btn btn-dark btn-social mx-2"
                                       href="<?php echo h(safe_url($registros['instagram'])); ?>"
                                       target="_blank" rel="noopener noreferrer"
                                       aria-label="Perfil del área de Instagram del área de <?php echo h($registros['nombrecompleto']); ?>">
                                        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Contact / outro video -->
        <section class="page-section" id="contact">
            <div class="container text-center">
                <div class="video-responsive mx-auto">
                    <video muted loop playsinline controls preload="metadata" aria-label="Video de cierre de Cempasúchil">
                        <source src="assets/img/video/4.mp4" type="video/mp4">
                        <source src="assets/img/video/4.webm" type="video/webm">
                        Tu navegador no soporta la reproducción de video HTML5.
                    </video>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer py-4">
            <div class="container">
                <div class="row align-items-start">
                    <div class="col-lg-6 my-lg-0 text-center text-lg-start">
                        <img src="assets/img/TituloSolo.png" alt="Cempasúchil" class="img-fluid footer-logo" loading="lazy" />
                    </div>
                    <div class="col-lg-6 text-lg-start">
                        <p class="mb-2"><strong>Cempasúchil</strong> — proyecto estudiantil independiente, octubre de 2023.</p>
                        <p class="mb-1">Desarrollado de la mano de la Escuela de Artes Plásticas y Audiovisuales (ARPA) de la BUAP, que facilitó el espacio, el acompañamiento académico y la sede de exhibición.</p>
                        <p class="mb-1 text-muted">Este sitio no es una publicación oficial de la institución ni cuenta con su aval. Todo el contenido es responsabilidad del equipo que desarrolló el proyecto.</p>
                        <p class="mb-0 text-muted">Gracias al personal docente y administrativo que hizo posible la exhibición.</p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Bootstrap core JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
                crossorigin="anonymous"></script>
        <!-- Core theme JS -->
        <script src="js/scripts.js"></script>
    </body>
</html>
