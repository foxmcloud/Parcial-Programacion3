
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Inscripción</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
 <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    
    include("validar_sesion.php");
    include("recursos.php");

    $existe_inscripcion = $inscripciones->ExisteInscripcion($_SESSION["usuario_id"]);
    
?>

<body class="bg-light">

<main class="container py-5">
  <div class="card shadow-sm mx-auto" style="max-width: 700px;">
    <div class="card-header bg-white">
      <h5 class="mb-0">Datos de Inscripción</h5>
    </div>

    <?php if ($existe_inscripcion): 
      $inscripcion_asociada = $inscripciones->ObtenerInscripcionIdUsuario($_SESSION["usuario_id"]); 
      //print_r($inscripcion_asociada);
    ?>
      <div class="card-body">
      <dl class="row mb-0">
        <dt class="col-sm-4">N° Inscripción</dt>
        <dd class="col-sm-8" id="inscripcion"><?php echo $inscripcion_asociada[0]['ID_INSCRIPCION']; ?></dd>
      
        <dt class="col-sm-4">Nombre y Apellido</dt>
        <dd class="col-sm-8" id="nombre"><?php echo $inscripcion_asociada[0]['NOMBRES'] . ' ' . $inscripcion_asociada[0]['APELLIDOS']; ?></dd>

        <dt class="col-sm-4">DNI</dt>
        <dd class="col-sm-8" id="dni"><?php echo $inscripcion_asociada[0]['DNI']; ?></dd>

        <dt class="col-sm-4">Domicilio</dt>
        <dd class="col-sm-8" id="curso"><?php echo $inscripcion_asociada[0]['DOMICILIO']; ?></dd>

        <dt class="col-sm-4">Fecha de Nacimiento</dt>
        <dd class="col-sm-8" id="curso"><?php echo date("d-m-Y", strtotime($inscripcion_asociada[0]['FECHA_NAC'])); ?></dd>

        <dt class="col-sm-4">Carrera</dt>
        <dd class="col-sm-8" id="carrera"><?php echo $inscripcion_asociada[0]['CARRERA']; ?></dd>

        <dt class="col-sm-4">Estado</dt>
        <dd class="col-sm-8">
          <span class="badge text-bg-info" id="estado"><?php echo ($inscripcion_asociada[0]['ESTADO'] == 1) ? "Confirmado" : "Borrador"; ?></span>
        </dd>
        
        
      </dl>
    </div>
    <?php else: ?>
      
      <div class="container text-center">
        <br>
            <h2>Sin datos cargados</h2>
        <br>
      </div>

    <?php endif; ?>

    

    <div class="card-footer bg-white d-flex justify-content-end gap-2">
      
      <?php if (!$existe_inscripcion):?>
      
      <a href="alta_inscripcion_form.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Nueva Inscripción
      </a>

      <?php else: ?>

        <?php if ($inscripcion_asociada[0]['ESTADO'] == 0):?>
          <a href="mod_inscripcion_form.php?id_usuario=<?php echo $_SESSION["usuario_id"]; ?>" class="btn btn-outline-secondary">
            <i class="bi bi-pencil-square me-1"></i> Modificar Datos
          </a>
        
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmar">Confirmar Inscripción</button>

        <?php else: 
          $ruta = $comprobantes->obtenerRutaComprobantes($inscripcion_asociada[0]['ID_INSCRIPCION']);
        ?>
          
        <a href="<?= htmlspecialchars($ruta[0]['RUTA']) ?>" class="btn btn-primary" target="_blank">Descargar Comprobante</a>
                  
        <?php endif; ?>

      <!-- Modal -->
        <div class="modal fade" id="confirmar">
          <div class="modal-dialog">
            <div class="modal-content">

              <div class="modal-body">
                ¿Estás seguro?
              </div>

              <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="confirmar_inscripcion.php?id_inscripcion=<?php echo $inscripcion_asociada[0]['ID_INSCRIPCION']; ?>" class="btn btn-danger">
                <i class="bi bi-pencil-square me-1"></i> Confirmar
                </a>
              </div>

            </div>
          </div>
        </div>
        <!-- Fin Modal -->

      <?php endif; ?>
      
    </div>
    <div>
      <?php
        if(isset($_GET['mensaje'])) {
          echo "<p class='alert alert-success fade show'>".$_GET['mensaje']."</p>";
        }
        ?>
    </div>  
  </div>

      
 

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>