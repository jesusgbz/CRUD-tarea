<?php
require __DIR__ . '/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    eliminar_usuario($_POST);
    header("Location: index.php");
    exit;
}

$resultado = obtener_usuarios();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Usuario</title>
  <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
  <a href="index.php">Inicio</a>
</nav>

<div class="container">
  <h2>Eliminar Usuario</h2>

  <form method="POST" id="formEliminar">
    <select name="id" required>
      <option value="">-- Selecciona un usuario --</option>
      <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
        <option value="<?php echo (int)$fila['id']; ?>">
          <?php echo (int)$fila['id'] . " - " . htmlspecialchars($fila['nombre']) . " " . htmlspecialchars($fila['apellido']); ?>
        </option>
      <?php endwhile; ?>
    </select>

    <button type="submit">Eliminar</button>
  </form>
</div>

<script>
(function(){
  const form = document.getElementById('formEliminar');
  form.addEventListener('submit', function(e){
    if (!form.id.value) {
      e.preventDefault();
      alert("Selecciona un usuario para eliminar.");
      return;
    }
    const ok = confirm("¿Seguro que deseas eliminar el usuario seleccionado?");
    if (!ok) {
      e.preventDefault();
    }
  });
})();
</script>

</body>
</html>