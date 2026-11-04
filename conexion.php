<?php
$host = "localhost"; // o "127.0.0.1"
$user = "root"; // Tu usuario de MySQL (por defecto es root)
$password = ""; // Tu contraseña de MySQL (si le pusiste una, ponla aquí)
$db = "base_datos_estudiofotografico"; // El nombre exacto de tu BD

$conexion = new mysqli($host, $user, $password, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8");

?>