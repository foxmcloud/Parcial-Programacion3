<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body class="bg-light">
  <?php
  session_start();
  ?>
  <div class="container mt-5 lg-6">
    <form action="Registroinsert.php" method="POST" class="p-4 bg-white border rounded shadow-sm">

            <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>


      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <div class="mb-3">
        <label for="passwordr" class="form-label">Repetir Password</label>
        <input type="password" class="form-control" id="passwordr" name="passwordr" required>
      </div>

      <div class="mb-3">
        <label for="tipoUsuario" class="form-label">Tipo de Usuario</label>
        <select class="form-select" id="tipoUsuario" name="tipo_usuario" required>
          <option value="" selected disabled>Seleccionar...</option>
          <option value="1">Alumno</option>
          <option value="2">Docente</option>
          <option value="3">Administrador</option>
        </select>
      </div>

  
      <br>
      <button type="submit" class="btn btn-primary">Guardar Usuario</button>
    </form>
  </div>

</body>

</html>