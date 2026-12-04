<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: login.html");
    exit();
}

$solicitante = $_SESSION['usuario_nombre'];

// Lógica para eliminar una solicitud
if (isset($_GET['eliminar'])) {
    $id_solicitud = $_GET['eliminar'];
    $delete = "DELETE FROM solicitudes WHERE id = $id_solicitud AND solicitante = '$solicitante'";
    $conexion->query($delete);
    header("Location: mis_solicitudes.php");
    exit();
}

// Consultamos solo las solicitudes de ESTE usuario
$sql = "SELECT * FROM solicitudes WHERE solicitante = '$solicitante' ORDER BY fecha DESC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Solicitudes | NOVA STUDIO</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <header class="encabezado header-servicios">
        <a class="marca" href="index.php">
            <img src="logof.png" alt="Logo de NOVA" class="logo">
            <span class="nombre-marca">NOVA <span class="texto-studio">STUDIO</span></span>
        </a>
        <nav class="navegacion">
            <a href="servicios.php">Ver Servicios</a>
        </nav>
    </header>

    <main class="contenedor-servicios">
        <h1 class="titulo-seccion-servicios">MIS SOLICITUDES</h1>

        <div class="contenedor-tabla">
            <table class="tabla-nova">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Servicio Solicitado</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultado->num_rows > 0) {
                        while($row = $resultado->fetch_assoc()) {
                            // Formateamos la fecha
                            $fecha = date('d/m/Y H:i', strtotime($row['fecha']));
                            
                            echo "<tr>";
                            echo "<td>" . $fecha . "</td>";
                            echo "<td>" . $row['nombre_servicio'] . "</td>";
                            echo "<td><span class='badge-estado " . strtolower($row['estado']) . "'>" . ucfirst($row['estado']) . "</span></td>";
                            echo "<td>
                                    <a href='mis_solicitudes.php?eliminar=" . $row['id'] . "' class='btn-eliminar' onclick='return confirm(\"¿Estás seguro de eliminar esta solicitud?\");'>Eliminar</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center;'>No tienes solicitudes pendientes.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>