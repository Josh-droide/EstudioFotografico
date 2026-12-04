<?php
session_start();
include 'conexion.php';

// Si no hay sesión, lo mandamos al login
if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: login.html");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: servicios.php");
    exit();
}

$id_servicio = $_GET['id'];
$sql = "SELECT * FROM servicios WHERE id = $id_servicio";
$resultado = $conexion->query($sql);
$servicio = $resultado->fetch_assoc();

if (!$servicio) {
    die("Servicio no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Servicio | NOVA STUDIO</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <header class="encabezado header-servicios">
        <a class="marca" href="index.php">
            <img src="logof.png" alt="Logo de NOVA" class="logo">
            <span class="nombre-marca">NOVA <span class="texto-studio">STUDIO</span></span>
        </a>
        <nav class="navegacion">
            <a href="servicios.php">← Volver a Servicios</a>
        </nav>
    </header>

    <main class="contenedor-servicios" style="display: flex; justify-content: center; align-items: center;">
        
        <div class="tarjeta-detalle">
            <img src="imagenes/servicios/<?php echo $servicio['imagen']; ?>" alt="<?php echo $servicio['nombre']; ?>" class="imagen-detalle">
            
            <div class="info-detalle">
                <h1><?php echo $servicio['nombre']; ?></h1>
                <p class="precio-detalle">$<?php echo number_format($servicio['precio'], 2); ?> MXN</p>
                
                <ul class="lista-detalles">
                    <li><strong>Cantidad de fotos:</strong> <?php echo $servicio['cantidad_fotos']; ?></li>
                    <li><strong>Tamaño:</strong> <?php echo $servicio['tamaño_fotos']; ?></li>
                </ul>

                <!-- Formulario que envía los datos a procesar_solicitud.php -->
                <form action="procesar_solicitud.php" method="POST">
                    <input type="hidden" name="servicio_id" value="<?php echo $servicio['id']; ?>">
                    <input type="hidden" name="servicio_nombre" value="<?php echo $servicio['nombre']; ?>">
                    <button type="submit" class="btn-reservar" style="border: none; cursor: pointer; width: 100%; font-size: 16px;">
                        CONFIRMAR RESERVACIÓN
                    </button>
                </form>
            </div>
        </div>

    </main>

</body>
</html>