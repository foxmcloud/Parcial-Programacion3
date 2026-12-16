
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Inscripciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
 <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    
    include("validar_sesion.php");
    include("recursos.php");

    $resultado = $inscripciones->ObtenerInscripciones();

    $total_registros = $total_result['total'];

    $total_paginas = ceil($total_registros / $registros_por_pagina);  
    
?>

<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-4">Listado de Inscripciones</h2>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>DNI</th>
                <th>Fecha Nac.</th>
                <th>Carrera</th>
                <th>Comprobante</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($fila = $resultado) { ?>
            <tr>
                <td><?= $fila['id_inscripcion'] ?></td>
                <td><?= $fila['nombres'] . " " . $fila['apellidos'] ?></td>
                <td><?= $fila['dni'] ?></td>
                <td><?= $fila['fecha_nac'] ?></td>
                <td><?= $fila['carrera'] ?></td>
                <td>
                    <?php if (!empty($fila['comprobante'])) { ?>
                        <a class="btn btn-sm btn-primary" target="_blank" href="<?= $fila['comprobante'] ?>">Ver</a>
                    <?php } else { ?>
                        <span class="text-muted">No disponible</span>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- PAGINACIÓN -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $total_paginas; $i++) { ?>
                <li class="page-item <?= ($i == $pagina ? 'active' : '') ?>">
                    <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>

</div>

</body>
</html>