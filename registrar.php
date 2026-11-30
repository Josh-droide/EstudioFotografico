<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['password'];

    // Verificar si el correo ya existe
    $check = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = $conexion->query($check);

    if ($resultado->num_rows > 0) {
        echo "Error: Este correo ya está registrado.";
    } else {
        // Insertar en usuarios (el rol por defecto es 'usuario')
        $sql = "INSERT INTO usuarios (nombre, telefono, correo, contraseña) VALUES ('$nombre', '$telefono', '$correo', '$contrasena')";
        
        if ($conexion->query($sql) === TRUE) {
            echo "Registro exitoso";
        } else {
            echo "Error: " . $conexion->error;
        }
    }
}
$conexion->close();
?>