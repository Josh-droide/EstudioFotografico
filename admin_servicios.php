<?php
session_start();
include 'conexion.php';

// Seguridad: Solo el admin puede entrar
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Lógica para eliminar un servicio
if (isset($_GET['eliminar'])) {
    $id_servicio = $_GET['eliminar'];
    $delete = "DELETE FROM servicios WHERE id = $id_servicio";
    $conexion->query($delete);
    header("Location: admin_servicios.php");
    exit();
}

// Consultamos todos los servicios
$sql = "SELECT * FROM servicios";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Servicios | Admin</title>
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
            <a href="admin_servicios.php" style="color: var(--dorado);">Servicios</a>
            <a href="admin_solicitudes.php">Solicitudes</a>
            <a href="cerrar_sesion.php" style="color: #ffcccc;">Salir</a>
        </nav>
    </header>

    <main class="contenedor-servicios">
        <div class="header-panel">
            <h1 class="titulo-seccion-servicios">GESTIÓN DE SERVICIOS</h1>
            <!-- Botón para ir al formulario de creación -->
            <a href="crear_servicio.php" class="btn-crear">+ NUEVO SERVICIO</a>
        </div>

        <div class="contenedor-tabla">
            <table class="tabla-nova">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre del Servicio</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultado->num_rows > 0) {
                        while($row = $resultado->fetch_assoc()) {
                            $rutaImg = "imagenes/servicios/" . $row['imagen'];
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td><img src='" . $rutaImg . "' style='width: 50px; height: 50px; object-fit: cover; border-radius: 5px;'></td>";
                            echo "<td>" . $row['nombre'] . "</td>";
                            echo "<td>$" . number_format($row['precio'], 2) . "</td>";
                            echo "<td>
                                    <a href='editar_servicio.php?id=" . $row['id'] . "' class='btn-editar'>Editar</a>
                                    <a href='admin_servicios.php?eliminar=" . $row['id'] . "' class='btn-eliminar' onclick='return confirm(\"¿Seguro que deseas eliminar este servicio?\");'>Eliminar</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No hay servicios registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>