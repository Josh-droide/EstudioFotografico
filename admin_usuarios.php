<?php
session_start();
include 'conexion.php';

// Seguridad: Solo el admin puede entrar
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Lógica para Activar/Desactivar
if (isset($_GET['cambiar_estado'])) {
    $id_usuario = $_GET['cambiar_estado'];
    $nuevo_estado = $_GET['estado'];
    
    $update = "UPDATE usuarios SET estado = '$nuevo_estado' WHERE id = $id_usuario";
    $conexion->query($update);
    header("Location: admin_usuarios.php");
    exit();
}

// Consultamos todos los usuarios (excepto al admin que está logueado para no auto-desactivarse)
$admin_actual = $_SESSION['usuario_correo'];
$sql = "SELECT * FROM usuarios WHERE correo != '$admin_actual' ORDER BY id DESC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | Admin</title>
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
            <a href="admin_usuarios.php" style="color: var(--dorado);">Usuarios</a>
            <a href="admin_servicios.php">Servicios</a>
            <a href="admin_solicitudes.php">Solicitudes</a>
            <a href="cerrar_sesion.php" style="color: #ffcccc;">Salir</a>
        </nav>
    </header>

    <main class="contenedor-servicios">
        <h1 class="titulo-seccion-servicios" style="margin-bottom: 20px;">GESTIÓN DE USUARIOS</h1>

        <div class="contenedor-tabla">
            <table class="tabla-nova">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Contraseña</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultado->num_rows > 0) {
                        while($row = $resultado->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['nombre'] . "</td>";
                            echo "<td>" . $row['telefono'] . "</td>";
                            echo "<td>" . $row['correo'] . "</td>";
                            // Mostramos la contraseña oculta por seguridad
                            echo "<td>********</td>"; 
                            echo "<td>
                                    <span class='badge-estado " . ($row['estado'] == 'activo' ? 'finalizado' : 'inactivo') . "'>
                                        " . ucfirst($row['estado']) . "
                                    </span>
                                  </td>";
                            
                            // Menú de acciones
                            echo "<td>
                                    <div class='menu-acciones-admin'>
                                        <button class='btn-acciones'>Acciones ▼</button>
                                        <div class='dropdown-acciones'>
                                            " . ($row['estado'] == 'activo' 
                                                ? "<a href='admin_usuarios.php?cambiar_estado=" . $row['id'] . "&estado=inactivo' class='dropdown-item text-rojo'>Desactivar</a>"
                                                : "<a href='admin_usuarios.php?cambiar_estado=" . $row['id'] . "&estado=activo' class='dropdown-item text-verde'>Activar</a>") . "
                                            <a href='modificar_usuario.php?id=" . $row['id'] . "' class='dropdown-item'>Modificar</a>
                                        </div>
                                    </div>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>No hay usuarios registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Script para que funcione el menú desplegable de Acciones -->
    <script>
        document.addEventListener('click', function(e) {
            if (!e.target.matches('.btn-acciones')) {
                var dropdowns = document.getElementsByClassName("dropdown-acciones");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('mostrar')) {
                        openDropdown.classList.remove('mostrar');
                    }
                }
            } else {
                var currentDropdown = e.target.nextElementSibling;
                currentDropdown.classList.toggle('mostrar');
            }
        });
    </script>

</body>
</html>