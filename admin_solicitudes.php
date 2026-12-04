<?php
session_start();
include 'conexion.php';

// Seguridad: Solo el admin puede entrar
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Lógica para eliminar una solicitud
if (isset($_GET['eliminar'])) {
    $id_solicitud = $_GET['eliminar'];
    $delete = "DELETE FROM solicitudes WHERE id = $id_solicitud";
    $conexion->query($delete);
    header("Location: admin_solicitudes.php");
    exit();
}

// Lógica para cambiar el estado de la solicitud
if (isset($_POST['cambiar_estado'])) {
    $id_solicitud = $_POST['id_solicitud'];
    $nuevo_estado = $_POST['nuevo_estado'];
    
    $update = "UPDATE solicitudes SET estado = '$nuevo_estado' WHERE id = $id_solicitud";
    $conexion->query($update);
    header("Location: admin_solicitudes.php");
    exit();
}

// Consultamos TODAS las solicitudes
$sql = "SELECT * FROM solicitudes ORDER BY fecha DESC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Solicitudes | Admin</title>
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
            <a href="admin_usuarios.php">Usuarios</a>
            <a href="admin_servicios.php">Servicios</a>
            <a href="admin_solicitudes.php" style="color: var(--dorado);">Solicitudes</a>
            <a href="cerrar_sesion.php" style="color: #ffcccc;">Salir</a>
        </nav>
    </header>

    <main class="contenedor-servicios">
        <h1 class="titulo-seccion-servicios" style="margin-bottom: 20px;">GESTIÓN DE SOLICITUDES</h1>

        <div class="contenedor-tabla">
            <table class="tabla-nova">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Servicio Solicitado</th>
                        <th>Solicitante</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultado->num_rows > 0) {
                        while($row = $resultado->fetch_assoc()) {
                            $fecha = date('d/m/Y H:i', strtotime($row['fecha']));
                            $estado_actual = $row['estado'];
                            
                            echo "<tr>";
                            echo "<td>" . $fecha . "</td>";
                            echo "<td>" . $row['nombre_servicio'] . "</td>";
                            echo "<td>" . $row['solicitante'] . "</td>";
                            
                            // Formulario en línea para cambiar el estado
                            echo "<td>
                                    <form method='POST' style='display:flex; gap:5px; margin:0;'>
                                        <input type='hidden' name='id_solicitud' value='" . $row['id'] . "'>
                                        <select name='nuevo_estado' class='select-estado'>
                                            <option value='solicitado' " . ($estado_actual == 'solicitado' ? 'selected' : '') . ">Solicitado</option>
                                            <option value='en proceso' " . ($estado_actual == 'en proceso' ? 'selected' : '') . ">En Proceso</option>
                                            <option value='finalizado' " . ($estado_actual == 'finalizado' ? 'selected' : '') . ">Finalizado</option>
                                        </select>
                                        <button type='submit' name='cambiar_estado' class='btn-actualizar'>OK</button>
                                    </form>
                                  </td>";
                            
                            echo "<td>
                                    <a href='admin_solicitudes.php?eliminar=" . $row['id'] . "' class='btn-eliminar' onclick='return confirm(\"¿Seguro que deseas eliminar esta solicitud?\");'>Eliminar</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No hay solicitudes registradas.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>