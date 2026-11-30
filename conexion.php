<?php
$host = "localhost"; 
$user = "root"; 
$password = "Porygon2#0233"; // Tu contraseña de MySQL Workbench
$db = "estudio_fotografico"; // <--- Nuevo nombre de la BD

$conexion = new mysqli($host, $user, $password, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>