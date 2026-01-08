<?php
include "conexion.php";

if ($_POST) {
    $nombre = $_POST['nombre'];
    $grado = $_POST['grado'];

    $conexion->query("INSERT INTO alumnos (nombre, grado)
                      VALUES ('$nombre', '$grado')");
}

$alumnos = $conexion->query("SELECT * FROM alumnos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-3">👩‍🎓 Gestión de Alumnos</h2>

    <form method="POST" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="grado" class="form-control" placeholder="Grado" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Agregar</button>
        </div>
    </form>

    <ul class="list-group mb-3">
        <?php while ($a = $alumnos->fetch_assoc()) { ?>
            <li class="list-group-item">
                <?= $a['nombre'] ?> - <?= $a['grado'] ?>
            </li>
        <?php } ?>
    </ul>

    <a href="index.php" class="btn btn-secondary">⬅ Volver</a>
</div>

</body>
</html>
