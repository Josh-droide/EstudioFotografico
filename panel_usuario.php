<?php
session_start();
include 'conexion.php';

// 1. Seguridad: Si no hay sesión o es admin, lo regresamos al login
if (!isset($_SESSION['usuario_nombre']) || $_SESSION['usuario_rol'] != 'usuario') {
    header("Location: login.html");
    exit();
}

$nombre_actual = $_SESSION['usuario_nombre'];
$email_actual = $_SESSION['usuario_email'];
$mensaje = "";

// 2. Lógica para actualizar los datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevo_nombre = $_POST['nombre'];
    $nueva_contrasena = $_POST['password'];
    $nuevo_email = $_POST['email'];

    // Si el usuario escribió una nueva contraseña, la actualizamos. Si no, dejamos la misma.
    if (!empty($nueva_contrasena)) {
        $update = "UPDATE usuarios SET nombre='$nuevo_nombre', email='$nuevo_email', `contraseña`='$nueva_contrasena' WHERE email='$email_actual'";
    } else {
        $update = "UPDATE usuarios SET nombre='$nuevo_nombre', email='$nuevo_email' WHERE email='$email_actual'";
    }
    
    if ($conexion->query($update) === TRUE) {
        // Actualizamos las variables de sesión por si cambió el nombre o correo
        $_SESSION['usuario_nombre'] = $nuevo_nombre;
        $_SESSION['usuario_email'] = $nuevo_email;
        $nombre_actual = $nuevo_nombre;
        $email_actual = $nuevo_email;
        $mensaje = "<p style='color: #d8b638; text-align:center;'>✅ Datos actualizados correctamente.</p>";
    } else {
        $mensaje = "<p style='color: red; text-align:center;'>❌ Error al actualizar: " . $conexion->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Panel | NOVA STUDIO</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-salir { background: #c33764; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; transition: 0.3s; }
        .btn-salir:hover { background: #a32a51; }
        .info-rol { color: var(--gris); font-size: 13px; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>

    <main class="contenedor-auth" style="min-height: 100vh;">
        <div class="caja-auth" style="max-width: 500px;">
            
            <div class="panel-header">
                <h2 style="text-align: left; margin: 0;">Mi Perfil</h2>
                <a href="cerrar_sesion.php" class="btn-salir">Cerrar Sesión</a>
            </div>

            <p class="info-rol">Rol actual: <strong>Usuario</strong></p>
            <?php echo $mensaje; ?>

            <form method="POST">
                <div class="grupo-input">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre" value="<?php echo $nombre_actual; ?>" required>
                </div>

                <div class="grupo-input">
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" value="<?php echo $email_actual; ?>" required>
                </div>

                <div class="grupo-input">
                    <label>Nueva Contraseña (dejar en blanco para no cambiar)</label>
                    <input type="password" name="password" placeholder="••••••••">
                </div>

                <button type="submit" class="boton" style="width: 100%;">GUARDAR CAMBIOS</button>
            </form>

            <br>
            <a href="index.html" class="volver-inicio">← Ir a la página principal</a>
        </div>
    </main>

</body>
</html>