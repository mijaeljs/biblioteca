<?php
include "conexion.php";
$ranking = $conexion->query("SELECT titulo, veces_prestado FROM libros ORDER BY veces_prestado DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ranking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2>🏆 Libros más leídos</h2>

    <table class="table table-striped">
        <tr class="table-dark">
            <th>Libro</th>
            <th>Veces prestado</th>
        </tr>
        <?php while ($l = $ranking->fetch_assoc()) { ?>
        <tr>
            <td><?= $l['titulo'] ?></td>
            <td><?= $l['veces_prestado'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="index.php" class="btn btn-secondary">⬅ Volver</a>
</div>

</body>
</html>
