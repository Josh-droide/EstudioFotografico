<?php
session_start(); 
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['email']; // En login.html el input se llama email
    $contrasena = $_POST['password'];

    // Buscamos en la nueva tabla usuarios y nueva columna correo
    $sql = "SELECT * FROM usuarios WHERE correo = '$correo' AND contraseña = '$contrasena'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // NUEVO: Verificamos si está activo
        if ($usuario['estado'] == 'inactivo') {
            echo "Tu cuenta ha sido desactivada. Contacta al administrador.";
            exit(); // Detenemos la ejecución
        }

         // Guardamos en sesión
        $_SESSION['usuario_id'] = $usuario['id']; // Guardamos el ID (nos servirá para las solicitudes)
        
        // Guardamos en sesión
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_correo'] = $usuario['correo']; 
        $_SESSION['usuario_rol'] = $usuario['rol'];

        if ($usuario['rol'] == 'admin') {
            echo "Login exitoso:admin";
        } else {
            echo "Login exitoso:usuario"; 
        }
    } else {
        echo "Credenciales incorrectas";
    }
}
$conexion->close();
?>