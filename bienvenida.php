<?php
// Iniciamos sesión para guardar el nombre del usuario
session_start();

// Si no hay un usuario logueado, lo regresamos al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido | NOVA STUDIO</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="bienvenida.css">
</head>
<body>
    <main class="pantalla-bienvenida">
        <div class="caja-bienvenida">
            <img src="logof.png" alt="Logo NOVA" class="logo-bienvenida">
            <h1>¡Bienvenido, <?php echo $_SESSION['usuario']; ?>!</h1>
            <p>Has iniciado sesión correctamente en NOVA STUDIO.</p>
            <a href="index.html" class="boton">ENTRAR AL SITIO</a>
        </div>
    </main>
</body>
</html>