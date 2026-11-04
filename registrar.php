<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir datos del formulario
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $contrasena = $_POST['password'];

    // 1. Verificar si el correo ya existe en la tabla
    $check = "SELECT * FROM registro WHERE email = '$email'";
    $resultado = $conexion->query($check);

    if ($resultado->num_rows > 0) {
        // Si el correo ya existe, devolvemos un mensaje de error
        echo "Error: Este correo ya está registrado.";
    } else {
        // 2. Insertar el nuevo usuario en la tabla registro
        $sql = "INSERT INTO registro (nombre, email, `contraseña`) VALUES ('$nombre', '$email', '$contrasena')";
        
        if ($conexion->query($sql) === TRUE) {
            // Si se guarda con éxito, PHP responde "Registro exitoso" (el JS lo leerá)
            echo "Registro exitoso";
        } else {
            echo "Error: " . $conexion->error;
        }
    }
}
$conexion->close();
?>