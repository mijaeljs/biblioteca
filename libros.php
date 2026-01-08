<?php
include "conexion.php";

if ($_POST) {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $copias = $_POST['copias'];

    $conexion->query("INSERT INTO libros (titulo, autor, copias_totales, copias_disponibles)
                      VALUES ('$titulo', '$autor', $copias, $copias)");
}

$libros = $conexion->query("SELECT * FROM libros");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-3">📘 Gestión de Libros</h2>

    <form method="POST" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="titulo" class="form-control" placeholder="Título" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="autor" class="form-control" placeholder="Autor" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="copias" class="form-control" placeholder="Copias" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Agregar</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Disponibles</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $libros->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['titulo'] ?></td>
                <td><?= $row['autor'] ?></td>
                <td><?= $row['copias_disponibles'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary">⬅ Volver</a>
</div>

</body>
</html>
