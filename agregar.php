<?php
require __DIR__ . '/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    insertar_usuario($_POST);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>
    <nav>
        <a href="index.php">Inicio</a>
    </nav>

    <div class="container">
        <form method="POST" id="formAgregar">
            <input name="nombre" placeholder="Nombre" required>
            <input name="apellido" placeholder="Apellido" required>
            <input name="email" placeholder="Email" required>
            <input name="telefono" placeholder="Teléfono">
            <input name="direccion" placeholder="Dirección">
            <input name="ciudad" placeholder="Ciudad">
            <input name="pais" placeholder="País">
            <input type="date" name="fecha">
            <select name="genero">
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
            </select>
            <button type="submit">Guardar</button>
        </form>
    </div>

<script>
(function(){
  const form = document.getElementById('formAgregar');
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