<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$mensaje = "";

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad_fotos'];
    $tamaño = $_POST['tamaño_fotos'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];

    $sql = "INSERT INTO servicios (nombre, cantidad_fotos, tamaño_fotos, precio, imagen) 
            VALUES ('$nombre', '$cantidad', '$tamaño', '$precio', '$imagen')";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: admin_servicios.php");
    } else {
        $mensaje = "Error: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Servicio | Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <main class="contenedor-auth" style="min-height: 100vh;">
        <div class="caja-auth" style="max-width: 600px;">
            <h2>CREAR NUEVO SERVICIO</h2>
            <?php if($mensaje) echo "<p style='color:red; text-align:center;'>$mensaje</p>"; ?>

            <form method="POST">
                <div class="grupo-input">
                    <label>Nombre del Servicio</label>
                    <input type="text" name="nombre" required placeholder="Ej. Sesión de Boda">
                </div>
                <div class="grupo-input">
                    <label>Cantidad de Fotos</label>
                    <input type="number" name="cantidad_fotos" required placeholder="Ej. 100">
                </div>
                <div class="grupo-input">
                    <label>Tamaño de las fotos</label>
                    <input type="text" name="tamaño_fotos" placeholder="Ej. Digitales HD, 10x15 cm">
                </div>
                <div class="grupo-input">
                    <label>Precio (MXN)</label>
                    <input type="number" step="0.01" name="precio" required placeholder="Ej. 1500.00">
                </div>
                <div class="grupo-input">
                    <label>Nombre de la Imagen</label>
                    <input type="text" name="imagen" placeholder="Ej. boda.jpg (debe estar en imagenes/servicios/)">
                </div>

                <button type="submit" class="boton" style="width: 100%;">GUARDAR SERVICIO</button>
                <br><br>
                <a href="admin_servicios.php" class="volver-inicio">← Volver a la tabla</a>
            </form>
        </div>
    </main>

</body>
</html>