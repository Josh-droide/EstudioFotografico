<?php
session_start(); // Inicia la sesión de PHP
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $contrasena = $_POST['password'];

    // Buscamos al usuario en la tabla 'usuarios' (que tiene el rol)
    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND `contraseña` = '$contrasena'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        // Guardamos sus datos
        $usuario = $resultado->fetch_assoc();
        
        // Guardamos los datos en la sesión de PHP
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_rol'] = $usuario['rol'];

        // Respuesta para el JavaScript
        if ($usuario['rol'] == 'usuario') {
            echo "Login exitoso:usuario";
        } else {
            echo "Login exitoso:admin"; 
        }
    } else {
        echo "Credenciales incorrectas";
    }
}
$conexion->close();
?>