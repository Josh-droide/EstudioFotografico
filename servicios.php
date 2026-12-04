<?php
session_start();
include 'conexion.php';

// Verificamos si hay sesión para el menú
$logueado = isset($_SESSION['usuario_nombre']);
$nombre_usuario = $logueado ? $_SESSION['usuario_nombre'] : '';
$rol_usuario = $logueado ? $_SESSION['usuario_rol'] : '';

// Consultamos todos los servicios de la base de datos
$sql = "SELECT * FROM servicios";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuestros Servicios | NOVA STUDIO</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Header -->
    <header class="encabezado header-servicios">
        <a class="marca" href="index.php">
            <img src="logof.png" alt="Logo de NOVA" class="logo">
            <span class="nombre-marca">NOVA <span class="texto-studio">STUDIO</span></span>
        </a>
        <nav class="navegacion">
            <a href="index.php">Inicio</a>
            <?php if ($logueado): ?>
                <a href="<?php echo ($rol_usuario === 'admin') ? 'admin_servicios.php' : 'mis_solicitudes.php'; ?>">
                    <?php echo ($rol_usuario === 'admin') ? 'Panel Admin' : 'Mis Solicitudes'; ?>
                </a>
            <?php else: ?>
                <a href="login.html">Iniciar Sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="contenedor-servicios">
        <h1 class="titulo-seccion-servicios">NUESTROS PAQUETES FOTOGRÁFICOS</h1>
        
        <div class="grid-servicios">
            <?php
            if ($resultado->num_rows > 0) {
                while($servicio = $resultado->fetch_assoc()) {
                    $imagenNombre = !empty($servicio['imagen']) ? $servicio['imagen'] : 'default.jpg';
                    $rutaImagen = "imagenes/servicios/" . $imagenNombre;
            ?>
                <div class="tarjeta-servicio">
                    <img src="<?php echo $rutaImagen; ?>" 
                         alt="<?php echo $servicio['nombre']; ?>" 
                         onerror="this.src='imagenes/servicios/default.jpg';"
                         class="imagen-tarjeta">
                    
                    <div class="info-servicio">
                        <h3 class="titulo-servicio"><?php echo $servicio['nombre']; ?></h3>
                        <p class="detalle-servicio"><strong><?php echo $servicio['cantidad_fotos']; ?> Fotos</strong> - Tamaño: <?php echo $servicio['tamaño_fotos']; ?></p>
                        <p class="precio-servicio">$<?php echo number_format($servicio['precio'], 2); ?> MXN</p>
                        
                        <a href="detalle_servicio.php?id=<?php echo $servicio['id']; ?>" class="btn-reservar">
                            VER DETALLES Y RESERVAR
                        </a>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo "<p class='mensaje-vacio'>No hay servicios disponibles por el momento.</p>";
            }
            ?>
        </div>
    </main>

</body>
</html>