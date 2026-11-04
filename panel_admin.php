<?php
session_start();
include 'conexion.php';

// 1. Seguridad: Si no es admin, lo pateamos al login
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] == 'usuario') {
    header("Location: login.html");
    exit();
}

$mensaje = "";

// 2. Lógica para cambiar el rol de un usuario
if (isset($_POST['cambiar_rol'])) {
    $email_usuario = $_POST['email_usuario'];
    $nuevo_rol = $_POST['nuevo_rol'];
    
    $update = "UPDATE usuarios SET rol='$nuevo_rol' WHERE email='$email_usuario'";
    if ($conexion->query($update) === TRUE) {
        $mensaje = "<p style='color: #d8b638; text-align:center;'>✅ Rol actualizado correctamente.</p>";
    } else {
        $mensaje = "<p style='color: red; text-align:center;'>❌ Error al actualizar rol.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin | NOVA STUDIO</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-salir { background: #c33764; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; transition: 0.3s; }
        .btn-salir:hover { background: #a32a51; }
        
        /* Estilos de la tabla */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; color: white; font-size: 13px; }
        th, td { padding: 12px 10px; border-bottom: 1px solid var(--gris-oscuro); text-align: left; }
        th { background-color: #1a1a1a; color: var(--dorado); }
        select { padding: 8px; background: #111; color: white; border: 1px solid var(--gris-oscuro); border-radius: 5px; }
        .btn-actualizar { padding: 8px 12px; background: var(--dorado); color: black; border: none; cursor: pointer; border-radius: 5px; font-weight: bold; }
        .btn-actualizar:hover { background: #e6c84a; }
    </style>
</head>
<body>

    <main class="contenedor-auth" style="min-height: 100vh; padding: 40px 20px;">
        <div class="caja-auth" style="max-width: 900px; width: 100%;">
            
            <div class="panel-header">
                <h2 style="text-align: left; margin: 0;">Panel de Administración</h2>
                <a href="cerrar_sesion.php" class="btn-salir">Cerrar Sesión</a>
            </div>

            <p style="color: white; margin-bottom: 20px;">
                Bienvenido, <strong><?php echo $_SESSION['usuario_nombre']; ?></strong>. 
                <span style="color: var(--gris);">(Rol: <?php echo $_SESSION['usuario_rol']; ?>)</span>
            </p>
            
            <?php echo $mensaje; ?>

            <h3 style="color: white; margin-top: 30px;">Gestión de Usuarios</h3>
            
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol Actual</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Consultamos a TODOS los usuarios de la base de datos
                        $sql = "SELECT * FROM usuarios";
                        $resultado = $conexion->query($sql);

                        if ($resultado->num_rows > 0) {
                            while($row = $resultado->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td>" . $row['nombre'] . "</td>";
                                echo "<td>" . $row['email'] . "</td>";
                                echo "<td><strong>" . $row['rol'] . "</strong></td>";
                                echo "<td>
                                    <form method='POST' style='display:flex; gap:5px; margin:0;'>
                                        <input type='hidden' name='email_usuario' value='" . $row['email'] . "'>
                                        <select name='nuevo_rol'>
                                            <option value='usuario'>Usuario</option>
                                            <option value='programador'>Programador</option>
                                            <option value='tester'>Tester</option>
                                            <option value='administrador'>Administrador</option>
                                        </select>
                                        <button type='submit' name='cambiar_rol' class='btn-actualizar'>Cambiar</button>
                                    </form>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No hay usuarios registrados.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <br><br>
            <a href="index.html" class="volver-inicio">← Ir a la página principal</a>
        </div>
    </main>

</body>
</html>