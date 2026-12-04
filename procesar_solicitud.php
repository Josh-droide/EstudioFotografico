<?php
session_start();
include 'conexion.php';

// Verificamos que el usuario esté logueado
if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servicio_nombre = $_POST['servicio_nombre'];
    $solicitante = $_SESSION['usuario_nombre']; // Sacamos el nombre de la sesión
    
    // Insertamos en la tabla solicitudes (la fecha se pone sola por el DEFAULT CURRENT_TIMESTAMP)
    $sql = "INSERT INTO solicitudes (nombre_servicio, solicitante) VALUES ('$servicio_nombre', '$solicitante')";
    
    if ($conexion->query($sql) === TRUE) {
        // Si todo sale bien, lo mandamos a sus solicitudes
        header("Location: mis_solicitudes.php");
    } else {
        echo "Error al guardar la solicitud: " . $conexion->error;
    }
}
?>