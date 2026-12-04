<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_usuarios.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE id = $id";
$resultado = $conexion->query($sql);
$usuario = $resultado->fetch_assoc();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['password'];

    // Si el admin escribió una nueva contraseña, la actualizamos. Si no, se queda la misma.
    if (!empty($contrasena)) {
        $update = "UPDATE usuarios SET nombre='$nombre', telefono='$telefono', correo='$correo', contraseña='$contrasena' WHERE id=$id";
    } else {
        $update = "UPDATE usuarios SET nombre='$nombre', telefono='$telefono', correo='$correo' WHERE id=$id";
    }
    
    if ($conexion->query($update) === TRUE) {
        header("Location: admin_usuarios.php");
    } else {
        $mensaje = "Error: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario | Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <main class="contenedor-auth" style="min-height: 100vh;">
        <div class="caja-auth" style="max-width: 500px;">
            <h2>MODIFICAR USUARIO</h2>
            <?php if($mensaje) echo "<p style='color:red; text-align:center;'>$mensaje</p>"; ?>

            <form method="POST">
                <div class="grupo-input">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>
                </div>
                <div class="grupo-input">
                    <label>Teléfono</label>
                    <input type="tel" name="telefono" value="<?php echo $usuario['telefono']; ?>">
                </div>
                <div class="grupo-input">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>" required>
                </div>
                <div class="grupo-input">
                    <label>Nueva Contraseña (dejar en blanco para no cambiar)</label>
                    <input type="password" name="password" placeholder="••••••••">
                </div>

                <button type="submit" class="boton" style="width: 100%;">GUARDAR CAMBIOS</button>
                <br><br>
                <a href="admin_usuarios.php" class="volver-inicio">← Cancelar y volver</a>
            </form>
        </div>
    </main>

</body>
</html>