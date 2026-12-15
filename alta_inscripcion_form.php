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
  require("validar_sesion.php");
  ?>
  <div class="container mt-5 lg-6">
    <form action="alta_inscripcion.php" method="POST" id="form" class="p-4 bg-white border rounded shadow-sm" enctype="multipart/form-data">

      <!-- Nombres -->
      <div class="mb-3">
        <label for="nombres" class="form-label">Nombres</label>
        <input type="text" class="form-control" id="nombres" name="nombres" maxlength="80" required>
      </div>

      <!-- Apellidos -->
      <div class="mb-3">
        <label for="apellidos" class="form-label">Apellidos</label>
        <input type="text" class="form-control" id="apellidos" name="apellidos" maxlength="80" required>
      </div>

      <!-- Domicilio -->
      <div class="mb-3">
        <label for="domicilio" class="form-label">Domicilio</label>
        <input type="text" class="form-control" id="domicilio" name="domicilio" maxlength="80" required>
      </div>

      <!-- DNI -->
      <div class="mb-3">
        <label for="dni" class="form-label">DNI</label>
        <input type="text" class="form-control" id="dni" name="dni" maxlength="20" required pattern="[0-9]{7,8}" title="Ingrese un número de DNI válido (7 u 8 dígitos)">
      </div>

      <!-- Fecha de Nacimiento -->
      <div class="mb-3">
        <label for="fecha_nac" class="form-label">Fecha de Nacimiento</label>
        <input type="date" class="form-control" id="fecha_nac" name="fecha_nac" required>
      </div>

      <!-- Carrera -->
      <div class="mb-3">
        <label for="carrera" class="form-label">Carrera</label>
        <input type="text" class="form-control" id="carrera" name="carrera" maxlength="80" required>
      </div>

      <!-- Archivos -->
       
       <div class="mb-3">
         <label for="formFileMultiple" class="form-label">Documentos</label>
          <input class="form-control" type="file" name="archivos[]" id="formFileMultiple" multiple>
        <div class="invalid-feedback" id="archivosError">
          <!-- Acá metemos los errores por JS -->
        </div>
      </div>
  
      <br>
      <button type="submit" id="btn-submit" class="btn btn-primary">Registrar Inscripcion</button>
    </form>
  </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/validar_archivo.js"></script>
</html>