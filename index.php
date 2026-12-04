<?php
session_start();
// Verificamos si hay una sesión iniciada
$logueado = isset($_SESSION['usuario_nombre']);
$nombre_usuario = $logueado ? $_SESSION['usuario_nombre'] : '';
$correo_usuario = $logueado ? $_SESSION['usuario_correo'] : '';
$rol_usuario = $logueado ? $_SESSION['usuario_rol'] : '';
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta name="description"
            content="NOVA STUDIO, estudio fotográfico. Capturamos momentos, creamos historias.">

        <meta name="theme-color" content="#080808">

        <title>NOVA STUDIO | Estudio Fotográfico</title>
        <!--CONEXION CON EL ARCHIVO CSS PARA EL DISEÑO Y COLORES DE LA PAGINA-->
        <link rel="stylesheet" href="styles.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>


        <!--TIPOGRAFIA Montserrat de google fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
            rel="stylesheet">

            <!--Carrusel -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
            
    </head>

    <body>

        <!-- ==========================
            ENCABEZADO
            ========================== -->

        <header class="encabezado">

            <a class="marca" href="#inicio" aria-label="NOVA STUDIO, inicio">

                <img src="logof.png"
                    alt="Logo de NOVA"
                    class="logo">

                    <span class="nombre-marca">
                        NOVA <span class="texto-studio">STUDIO</span>
                    </span>

            </a>

            

            <nav class="navegacion" aria-label="Navegación principal">
                <a href="#inicio">Inicio</a>
                <a href="#estudio">El estudio</a>
                <a href="#contacto">Contacto</a>

                <?php if ($logueado): ?>
                    <!-- ENLACES PRINCIPALES PARA USUARIO/ADMIN -->
                    <?php if ($rol_usuario === 'admin'): ?>
                        <a href="admin_usuarios.php">Usuarios</a>
                        <a href="admin_servicios.php">Servicios</a>
                        <a href="admin_solicitudes.php">Solicitudes</a>
                    <?php else: ?>
                        <a href="servicios.php">Ver Servicios</a>
                        <a href="mis_solicitudes.php">Mis Solicitudes</a>
                    <?php endif; ?>

                    <!-- MENÚ DESPLEGABLE DEL PERFIL -->
                    <div class="menu-usuario-contenedor">
                        <button class="btn-usuario" id="btnUsuario" aria-label="Menú de usuario">
                            <img src="imagenes/Usuario.jpeg" alt="Foto de perfil" class="img-avatar">
                        </button>

                        <div class="dropdown-usuario" id="dropdownUsuario">
                            <div class="info-usuario">
                                <p class="nombre-usuario"><?php echo $nombre_usuario; ?></p>
                                <p class="correo-usuario"><?php echo $correo_usuario; ?></p>
                            </div>
                            <div class="acciones-usuario">
                                <a href="<?php echo ($rol_usuario === 'admin') ? 'panel_admin.php' : 'panel_usuario.php'; ?>" class="btn-accion">Mi Perfil</a>
                                <a href="cerrar_sesion.php" class="btn-accion cerrar">Cerrar Sesión</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- BOTONES DE INVITADO -->
                    <div id="botonesInvitado" style="display: flex; gap: 32px;">
                        <a href="login.html">Iniciar Sesión</a>
                        <a href="registro.html">Registrarse</a>
                    </div>
                <?php endif; ?>
            </nav>

        </header>


        <main>

            <!-- ==========================
                PORTADA PRINCIPAL
                ========================== -->

            <section class="portada" id="inicio">

                <div class="contenido-portada">

                    <!-- Logo central -->

                    <div class="logo-central">

                        <img src="logof.png"
                            alt="Logo central de NOVA STUDIO">

                    </div>

                    <p class="etiqueta">
                        ESTUDIO FOTOGRÁFICO
                    </p>

                    <h1>NOVA</h1>

                    <div class="linea-decorativa"></div>

                    <h2>
                        Capturamos momentos.<br>
                        <span>Creamos historias.</span>
                    </h2>

                    <p class="descripcion">
                        Transformamos instantes en imágenes
                        que cuentan historias y permanecen en el tiempo.
                    </p>

                    <a href="#estudio" class="boton">
                        DESCUBRE NOVA
                        <span aria-hidden="true">↗</span>
                    </a>

                </div>

                <div class="indicador">
                    <span></span>
                    CREATIVIDAD · LUZ · EMOCIÓN
                </div>

                <br>
                            <!-- CARRUSEL  -->
                <div class="container-carrusel-nova">
                    <div class="carousel-inner-nativo">
                        
                        <div class="carousel-item active">
                            <img src="imagenes/boda1.jpg" alt="">
                        </div>
                        <div class="carousel-item">
                            <img src="imagenes/retrato1.jpg" alt="">
                        </div>
                        <div class="carousel-item">
                            <img src="imagenes/retrato2.jpg" alt="Retrato 2">
                        </div>
                        <div class="carousel-item">
                            <img src="imagenes/boda2.jpg" alt="Boda 2">
                        </div>
                        <div class="carousel-item">
                            <img src="imagenes/perfil.jpg" alt="Perfil">
                        </div>
                        <div class="carousel-item">
                            <img src="imagenes/celebracion.jpg" alt="Celebración">
                        </div>
                        <div class="carousel-item">
                            <img src="imagenes/retrato3.jpg" alt="Retrato 3">
                        </div>
                        <div class="carousel-item">
                            <img src="imagenes/boda3.jpg" alt="Boda 3">
                        </div>
                        
                    </div>
                </div>
                

            </section>


            <!-- ==========================
                PORTAFOLIO FOTOGRÁFICO
                ========================== -->

            <section class="portafolio" id="estudio">

                <h2 class="titulo-portafolio">
                    NUESTRO PORTAFOLIO
                </h2>

                <div class="linea-portafolio"></div>


                <!-- Filtros de categorías -->

                <div class="filtros-portafolio"
                    role="group"
                    aria-label="Filtrar fotografías por categoría">

                    <button type="button"
                            class="filtro activo"
                            data-categoria="todos"
                            aria-pressed="true">
                        Todos
                    </button>

                    <button type="button"
                            class="filtro"
                            data-categoria="retratos"
                            aria-pressed="false">
                        Retratos
                    </button>

                    <button type="button"
                            class="filtro"
                            data-categoria="bodas"
                            aria-pressed="false">
                        Bodas
                    </button>

                    <button type="button"
                            class="filtro"
                            data-categoria="perfil"
                            aria-pressed="false">
                        Perfil Profesional
                    </button>

                    <button type="button"
                            class="filtro"
                            data-categoria="celebraciones"
                            aria-pressed="false">
                        Celebraciones
                    </button>

                </div>


                <!-- Galería de fotografías -->

                <div class="galeria-portafolio">

                    <!-- RETRATOS -->

                    <article class="foto-portafolio"
                            data-categoria="retratos">
                        <img src="imagenes/retrato1.jpg"
                            alt="Sesión fotográfica de retrato 1"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="retratos">
                        <img src="imagenes/retrato2.jpg"
                            alt="Sesión fotográfica de retrato 2"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="retratos">
                        <img src="imagenes/retrato3.jpg"
                            alt="Sesión fotográfica de retrato 3"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="retratos">
                        <img src="imagenes/retrato4.jpg"
                            alt="Sesión fotográfica de retrato 4"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="retratos">
                        <img src="imagenes/retrato5.jpg"
                            alt="Sesión fotográfica de retrato 5"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="retratos">
                        <img src="imagenes/retrato6.jpg"
                            alt="Sesión fotográfica de retrato 6"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="retratos">
                        <img src="imagenes/retrato7.jpg"
                            alt="Sesión fotográfica de retrato 7"
                            loading="lazy">
                    </article>


                    <!-- BODAS -->

                    <article class="foto-portafolio"
                            data-categoria="bodas">
                        <img src="imagenes/boda1.jpg"
                            alt="Ceremonia de boda 1"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="bodas">
                        <img src="imagenes/boda2.jpg"
                            alt="Ceremonia de boda 2"
                            loading="lazy">
                    </article>

                    <article class="foto-portafolio"
                            data-categoria="bodas">
                        <img src="imagenes/boda3.jpg"
                            alt="Ceremonia de boda 3"
                            loading="lazy">
                    </article>


                    <!-- PERFIL PROFESIONAL -->

                    <article class="foto-portafolio"
                            data-categoria="perfil">

                        <img src="imagenes/perfil.jpg"
                            alt="Fotografía de perfil profesional"
                            loading="lazy">

                    </article>


                    <!-- CELEBRACIONES -->

                    <article class="foto-portafolio"
                            data-categoria="celebraciones">

                        <img src="imagenes/celebracion.jpg"
                            alt="Celebración nocturna con iluminación decorativa"
                            loading="lazy">

                    </article>

                </div>

            </section>

        </main>


        <!-- ========================== PIE DE PÁGINA ========================== -->

        <footer id="contacto">

            <p>NOVA STUDIO</p>

            <span>
                ESTUDIO FOTOGRÁFICO · © 2026
            </span>

        </footer>


        <!-- ==========================
            CONEXION CON EL JAVASCRIPT DE LOS FILTROS
            ========================== -->

        <script src="filtro.js"></script>

        <!--
        Conexion para el js de el carrusel 
        -->

        <script src="carrucel.js"></script>

        <!--conexion con el menu-->
        <script src="menu_usuario.js"></script
    </body>
</html>
