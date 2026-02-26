<?php
require __DIR__ . '/includes/funciones.php';
$resultado = obtener_usuarios();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>
    <header>
        <h1>Sistema CRUD de Usuarios</h1>
    </header>
    <nav>
        <a href="agregar.php">Agregar Usuario</a>
        <a href="editar.php">Editar Usuario</a>
        <a href="eliminar.php">Eliminar Usuario</a>
    </nav>
    <div class="container">
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
            </tr>
            <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?php echo (int)$fila['id']; ?></td>
                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                <td><?php echo htmlspecialchars($fila['apellido']); ?></td>
                <td><?php echo htmlspecialchars($fila['email']); ?></td>
                <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                <td><?php echo htmlspecialchars($fila['ciudad']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>