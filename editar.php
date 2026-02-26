<?php
require __DIR__ . '/includes/funciones.php';

// 1) Si guardan cambios (POST), actualiza y redirige
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    editar_usuario($_POST);
    header("Location: index.php");
    exit;
}

// 2) Lista para seleccionar usuario
$resultado = obtener_usuarios();

// 3) Si eligieron un usuario (GET), cargarlo para editar
$usuario = null;
$idSeleccionado = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idSeleccionado > 0) {
    $usuario = obtener_usuario_por_id($idSeleccionado);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
  <a href="index.php">Inicio</a>
</nav>

<div class="container">
  <h2>Editar Usuario</h2>

  <!-- Selector (GET) -->
  <form method="GET" id="formSeleccionEditar">
    <select name="id" required>
      <option value="">-- Selecciona un usuario --</option>
      <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
        <option value="<?php echo (int)$fila['id']; ?>" <?php echo ($idSeleccionado === (int)$fila['id']) ? 'selected' : ''; ?>>
          <?php echo (int)$fila['id'] . " - " . htmlspecialchars($fila['nombre']) . " " . htmlspecialchars($fila['apellido']); ?>
        </option>
      <?php endwhile; ?>
    </select>
    <button type="submit">Cargar</button>
  </form>

  <br>

  <?php if ($usuario): ?>
    <!-- Formulario (POST) -->
    <form method="POST" id="formEditar">
      <input type="hidden" name="id" value="<?php echo (int)$usuario['id']; ?>">

      <input name="nombre" placeholder="Nombre" required value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>">
      <input name="apellido" placeholder="Apellido" required value="<?php echo htmlspecialchars($usuario['apellido'] ?? ''); ?>">
      <input name="email" placeholder="Email" required value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>">
      <input name="telefono" placeholder="Teléfono" value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>">
      <input name="direccion" placeholder="Dirección" value="<?php echo htmlspecialchars($usuario['direccion'] ?? ''); ?>">
      <input name="ciudad" placeholder="Ciudad" value="<?php echo htmlspecialchars($usuario['ciudad'] ?? ''); ?>">
      <input name="pais" placeholder="País" value="<?php echo htmlspecialchars($usuario['pais'] ?? ''); ?>">

      <input type="date" name="fecha" value="<?php echo htmlspecialchars($usuario['fecha_nacimiento'] ?? ''); ?>">

      <select name="genero">
        <option value="Masculino" <?php echo (($usuario['genero'] ?? '') === 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
        <option value="Femenino" <?php echo (($usuario['genero'] ?? '') === 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
      </select>

      <button type="submit">Guardar cambios</button>
    </form>
  <?php endif; ?>
</div>

<script>
(function(){
  // Validación del selector (GET)
  const formSel = document.getElementById('formSeleccionEditar');
  formSel.addEventListener('submit', function(e){
    if (!formSel.id.value) {
      e.preventDefault();
      alert("Selecciona un usuario para editar.");
    }
  });

  // Validación del form de edición (POST) si existe
  const form = document.getElementById('formEditar');
  if (!form) return;

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  form.addEventListener('submit', function(e){
    const nombre = form.nombre.value.trim();
    const apellido = form.apellido.value.trim();
    const email = form.email.value.trim();
    const telefono = form.telefono.value.trim();

    let errores = [];

    if (nombre.length < 2) errores.push("Nombre debe tener al menos 2 caracteres.");
    if (apellido.length < 2) errores.push("Apellido debe tener al menos 2 caracteres.");
    if (!emailRegex.test(email)) errores.push("Email inválido.");

    if (telefono) {
      const digits = telefono.replace(/\D/g,'');
      if (digits.length < 7) errores.push("Teléfono inválido (mínimo 7 dígitos).");
    }

    if (errores.length) {
      e.preventDefault();
      alert(errores.join("\\n"));
    }
  });
})();
</script>

</body>
</html>