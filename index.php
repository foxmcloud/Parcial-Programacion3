
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="bg-light">
  <?php
    session_start(); 
  ?>
  <div class="container .container-sm col-lg-4" >
    <h2>Iniciar Sesion</h2>
     <form action="usuarios/logincheck.php" method="POST" class="p-4 bg-white border rounded shadow-sm">

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <?php
    	if(isset($_GET['error'])) {
		    echo "<p class='alert alert-danger alert-dismissible fade show'>".$_GET['error']."</p>";
    	}
    	?>
      
      
      <br>
      <button type="submit" class="btn btn-primary">Iniciar sesion</button>
      <hr>
  </form>

  </div>

</body>
</html>