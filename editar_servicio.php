<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_servicios.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM servicios WHERE id = $id";
$resultado = $conexion->query($sql);
$servicio = $resultado->fetch_assoc();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad_fotos'];
    $tamaño = $_POST['tamaño_fotos'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];

    $update = "UPDATE servicios SET nombre='$nombre', cantidad_fotos='$cantidad', tamaño_fotos='$tamaño', precio='$precio', imagen='$imagen' WHERE id=$id";
    
    if ($conexion->query($update) === TRUE) {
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
    <title>Editar Servicio | Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <main class="contenedor-auth" style="min-height: 100vh;">
        <div class="caja-auth" style="max-width: 600px;">
            <h2>EDITAR SERVICIO</h2>
            <?php if($mensaje) echo "<p style='color:red; text-align:center;'>$mensaje</p>"; ?>

            <form method="POST">
                <div class="grupo-input">
                    <label>Nombre del Servicio</label>
                    <input type="text" name="nombre" value="<?php echo $servicio['nombre']; ?>" required>
                </div>
                <div class="grupo-input">
                    <label>Cantidad de Fotos</label>
                    <input type="number" name="cantidad_fotos" value="<?php echo $servicio['cantidad_fotos']; ?>" required>
                </div>
                <div class="grupo-input">
                    <label>Tamaño de las fotos</label>
                    <input type="text" name="tamaño_fotos" value="<?php echo $servicio['tamaño_fotos']; ?>">
                </div>
                <div class="grupo-input">
                    <label>Precio (MXN)</label>
                    <input type="number" step="0.01" name="precio" value="<?php echo $servicio['precio']; ?>" required>
                </div>
                <div class="grupo-input">
                    <label>Nombre de la Imagen</label>
                    <input type="text" name="imagen" value="<?php echo $servicio['imagen']; ?>">
                </div>

                <button type="submit" class="boton" style="width: 100%;">ACTUALIZAR SERVICIO</button>
                <br><br>
                <a href="admin_servicios.php" class="volver-inicio">← Cancelar y volver</a>
            </form>
        </div>
    </main>

</body>
</html>