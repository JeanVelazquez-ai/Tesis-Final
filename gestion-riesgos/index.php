
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Comunitaria de Riesgos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">

        <a href="index.php" class="brand">
            <div class="brand-icon">GR</div>
            <div>
                <strong>Gestión de Riesgos</strong>
                <small>Comunidad Segura</small>
            </div>
        </a>

        <nav class="nav-links">
            <a href="#inicio">Inicio</a>
            <a href="#nosotros">Acerca del proyecto</a>
            <a href="#funciones">Funcionalidades</a>
        </nav>

        <a href="login.php" class="btn btn-primary nav-button">
            Iniciar sesión
        </a>

    </div>
</header>

<main>

    <!-- PORTADA -->
    <section class="hero" id="inicio">
        <div class="container hero-content">

            <div class="hero-text">

                <span class="eyebrow">
                    PREVENCIÓN Y PARTICIPACIÓN COMUNITARIA
                </span>

                <h1>
                    Una comunidad preparada
                    <span>es una comunidad más segura.</span>
                </h1>

                <p>
                    Una plataforma diseñada para facilitar el registro,
                    seguimiento e identificación de incidentes relacionados
                    con lluvias e inundaciones en nuestra comunidad.
                </p>

                <div class="hero-buttons">
                    <a href="login.php" class="btn btn-primary">
                        Acceder a la plataforma
                    </a>

                    <a href="#nosotros" class="btn btn-outline">
                        Conocer el proyecto
                    </a>
                </div>

                <div class="hero-note">
                    <span class="note-dot"></span>
                    Tecnología al servicio de la comunidad
                </div>

            </div>

            <!-- TARJETA INFORMATIVA -->
            <div class="hero-visual">

                <div class="visual-card">

                    <div class="visual-header">
                        <div>
                            <small>PLATAFORMA COMUNITARIA</small>
                            <h3>Gestión de incidentes</h3>
                        </div>
                        <span class="status-indicator"></span>
                    </div>

                    <div class="visual-map">
                        <div class="map-grid"></div>

                        <div class="map-road road-one"></div>
                        <div class="map-road road-two"></div>
                        <div class="map-road road-three"></div>

                        <div class="map-marker marker-one">!</div>
                        <div class="map-marker marker-two">!</div>
                        <div class="map-marker marker-three">!</div>

                        <div class="map-label">
                            <span></span> Zona de referencia
                        </div>
                    </div>

                    <div class="visual-footer">
                        <div>
                            <span class="mini-icon blue">01</span>
                            <div>
                                <strong>Reportes ciudadanos</strong>
                                <small>Registro de incidentes</small>
                            </div>
                        </div>

                        <div>
                            <span class="mini-icon yellow">02</span>
                            <div>
                                <strong>Seguimiento</strong>
                                <small>Gestión comunitaria</small>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="floating-message">
                    <span class="floating-icon">✓</span>
                    <div>
                        <strong>Participación ciudadana</strong>
                        <small>Juntos prevenimos riesgos</small>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ACERCA DEL PROYECTO -->
    <section class="about section" id="nosotros">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">NUESTRO PROPÓSITO</span>
                <h2>Información organizada para una mejor prevención</h2>
                <p>
                    Buscamos facilitar la comunicación entre los moradores
                    y sus representantes comunitarios mediante una
                    herramienta tecnológica accesible.
                </p>
            </div>

            <div class="about-grid">

                <article class="info-card">
                    <div class="card-icon blue-bg">01</div>
                    <h3>Identificar</h3>
                    <p>
                        Reconocer los incidentes ocasionados por lluvias,
                        acumulación de agua y problemas de drenaje.
                    </p>
                </article>

                <article class="info-card">
                    <div class="card-icon yellow-bg">02</div>
                    <h3>Registrar</h3>
                    <p>
                        Centralizar los reportes ciudadanos con
                        descripciones, fotografías y ubicaciones.
                    </p>
                </article>

                <article class="info-card">
                    <div class="card-icon green-bg">03</div>
                    <h3>Dar seguimiento</h3>
                    <p>
                        Facilitar la revisión de incidentes y la
                        organización de actividades preventivas.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- FUNCIONALIDADES -->
    <section class="features section" id="funciones">
        <div class="container features-content">

            <div>
                <span class="eyebrow">FUNCIONALIDADES</span>
                <h2>Una herramienta para trabajar en comunidad</h2>
                <p>
                    La plataforma permitirá organizar la información
                    relacionada con los incidentes del sector y facilitar
                    su seguimiento por parte de los responsables comunitarios.
                </p>
            </div>

            <div class="feature-list">

                <div class="feature-item">
                    <span>✓</span>
                    Registro de reportes ciudadanos
                </div>

                <div class="feature-item">
                    <span>✓</span>
                    Fotografías y ubicación geográfica
                </div>

                <div class="feature-item">
                    <span>✓</span>
                    Administración y seguimiento de incidentes
                </div>

                <div class="feature-item">
                    <span>✓</span>
                    Visualización de puntos críticos en mapas
                </div>

                <div class="feature-item">
                    <span>✓</span>
                    Estadísticas y actividades preventivas
                </div>

            </div>

        </div>
    </section>

    <!-- ACCESO -->
    <section class="access-section">
        <div class="container access-content">
            <div>
                <h2>Forma parte de una comunidad más preparada.</h2>
                <p>
                    Accede a la plataforma y participa en la gestión
                    comunitaria de incidentes.
                </p>
            </div>

            <a href="login.php" class="btn btn-white">
                Iniciar sesión
            </a>
        </div>
    </section>

</main>

<footer class="footer">
    <div class="container footer-content">
        <div>
            <strong>Gestión Comunitaria de Riesgos</strong>
            <p>Plataforma web de participación y prevención comunitaria.</p>
        </div>

        <span>Proyecto académico · Desarrollo de Software</span>
    </div>
</footer>

</body>
</html>
