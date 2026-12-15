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
  include("validar_sesion.php");
  include("recursos.php");
  
  $usuario_id = $_GET['id_usuario'];

  $inscripcion_asociada = $inscripciones->ObtenerInscripcionIdUsuario($usuario_id); 

  ?>
  <div class="container mt-5 lg-6">
    <form action="mod_inscripcion.php" method="POST" class="p-4 bg-white border rounded shadow-sm" enctype="multipart/form-data">
      <input type="hidden" name="id_inscripcion" value="<?php echo $inscripcion_asociada[0]['ID_INSCRIPCION']; ?>">
      <!-- Nombres -->
      <div class="mb-3">
        <label for="nombres" class="form-label">Nombres</label>
        <input type="text" class="form-control" id="nombres" name="nombres" maxlength="80" value="<?php echo $inscripcion_asociada[0]['NOMBRES'] ;?>" required>
      </div>

      <!-- Apellidos -->
      <div class="mb-3">
        <label for="apellidos" class="form-label">Apellidos</label>
        <input type="text" class="form-control" id="apellidos" name="apellidos" maxlength="80" value="<?php echo $inscripcion_asociada[0]['APELLIDOS'] ;?>" required>
      </div>

      <!-- Domicilio -->
      <div class="mb-3">
        <label for="domicilio" class="form-label">Domicilio</label>
        <input type="text" class="form-control" id="domicilio" name="domicilio" maxlength="80" value="<?php echo $inscripcion_asociada[0]['DOMICILIO'] ;?>" required>
      </div>

      <!-- DNI -->
      <div class="mb-3">
        <label for="dni" class="form-label">DNI</label>
        <input type="text" class="form-control" id="dni" name="dni" maxlength="20" value="<?php echo $inscripcion_asociada[0]['DNI'] ;?>" required pattern="[0-9]{7,8}" title="Ingrese un número de DNI válido (7 u 8 dígitos)">
      </div>

      <!-- Fecha de Nacimiento -->
      <div class="mb-3">
        <label for="fecha_nac" class="form-label">Fecha de Nacimiento</label>
        <input type="date" class="form-control" id="fecha_nac" name="fecha_nac" value="<?php echo date("Y-m-d", strtotime($inscripcion_asociada[0]['FECHA_NAC'])) ;?>" required>
      </div>

      <!-- Carrera -->
      <div class="mb-3">
        <label for="carrera" class="form-label">Carrera</label>
      
        <select class="form-select" id="carrera" name="carrera" value="<?php echo $inscripcion_asociada[0]['CARRERA'] ;?>" required>
          <option value="" disabled>Seleccionar...</option>
          <option value="Desarrollo de Software"     <?= $inscripcion_asociada[0]['CARRERA'] == "Desarrollo de Software"     ? "selected" : "" ?>>Desarrollo de Software</option>
          <option value="Diseñador Grafico"          <?= $inscripcion_asociada[0]['CARRERA'] == "Diseñador Grafico"          ? "selected" : "" ?>>Diseñador Grafico</option>
          <option value="Administracion de empresas" <?= $inscripcion_asociada[0]['CARRERA'] == "Administracion de empresas" ? "selected" : "" ?>>Administracion de empresas</option>
          <option value="Mantenimiento"              <?= $inscripcion_asociada[0]['CARRERA'] == "Mantenimiento"              ? "selected" : "" ?>>Mantenimiento</option>
        </select>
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
      <button type="submit" id="btn-submit" class="btn btn-primary">Modificar Inscripcion</button>
    </form>
  </div>

</body>

<script src="js/validar_archivo.js"></script>

</html>