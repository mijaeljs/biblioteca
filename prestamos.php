<?php
include "conexion.php";

/* ===== PRESTAR LIBRO ===== */
if (isset($_POST['prestar'])) {
    $alumno = $_POST['alumno'];
    $libro = $_POST['libro'];

    $conexion->query("INSERT INTO prestamos (alumno_id, libro_id, fecha_prestamo)
                      VALUES ($alumno, $libro, CURDATE())");

    $conexion->query("UPDATE libros
                      SET copias_disponibles = copias_disponibles - 1,
                          veces_prestado = veces_prestado + 1
                      WHERE id = $libro");
}

/* ===== DEVOLVER LIBRO ===== */
if (isset($_GET['devolver'])) {
    $id = $_GET['devolver'];

    $dato = $conexion->query("SELECT libro_id FROM prestamos WHERE id = $id");
    $row = $dato->fetch_assoc();
    $libro_id = $row['libro_id'];

    $conexion->query("UPDATE prestamos
                      SET devuelto = 1,
                          fecha_devolucion = CURDATE()
                      WHERE id = $id");

    $conexion->query("UPDATE libros
                      SET copias_disponibles = copias_disponibles + 1
                      WHERE id = $libro_id");
}


$alumnos = $conexion->query("SELECT * FROM alumnos");
$libros = $conexion->query("SELECT * FROM libros WHERE copias_disponibles > 0");

$prestamos = $conexion->query("
SELECT prestamos.id, alumnos.nombre, libros.titulo, prestamos.fecha_prestamo
FROM prestamos
JOIN alumnos ON prestamos.alumno_id = alumnos.id
JOIN libros ON prestamos.libro_id = libros.id
WHERE prestamos.devuelto = 0
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-3">📄 Préstamos de Libros</h2>

    <form method="POST" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="alumno" class="form-select">
                <?php while ($a = $alumnos->fetch_assoc()) { ?>
                    <option value="<?= $a['id'] ?>"><?= $a['nombre'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-4">
            <select name="libro" class="form-select">
                <?php while ($l = $libros->fetch_assoc()) { ?>
                    <option value="<?= $l['id'] ?>"><?= $l['titulo'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-4">
            <button class="btn btn-warning w-100" name="prestar">Prestar</button>
        </div>
    </form>

    <h4>📌 Libros no devueltos</h4>
    <table class="table table-bordered">
        <tr class="table-dark">
            <th>Alumno</th>
            <th>Libro</th>
            <th>Fecha</th>
            <th>Acción</th>
        </tr>
        <?php while ($p = $prestamos->fetch_assoc()) { ?>
        <tr>
            <td><?= $p['nombre'] ?></td>
            <td><?= $p['titulo'] ?></td>
            <td><?= $p['fecha_prestamo'] ?></td>
            <td>
                <a href="prestamos.php?devolver=<?= $p['id'] ?>" class="btn btn-success btn-sm">
                    Devolver
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

        <h4 class="mt-4 text-danger">⏰ Préstamos con retraso</h4>

    <?php
    $retrasos = $conexion->query("
    SELECT alumnos.nombre, libros.titulo,
    DATEDIFF(CURDATE(), prestamos.fecha_prestamo) AS dias
    FROM prestamos
    JOIN alumnos ON prestamos.alumno_id = alumnos.id
    JOIN libros ON prestamos.libro_id = libros.id
    WHERE prestamos.devuelto = 0
    AND DATEDIFF(CURDATE(), prestamos.fecha_prestamo) > 7
    ");
    ?>

    <table class="table table-bordered">
    <tr class="table-danger">
        <th>Alumno</th>
        <th>Libro</th>
        <th>Días de retraso</th>
    </tr>

    <?php while ($r = $retrasos->fetch_assoc()) { ?>
    <tr>
        <td><?= $r['nombre'] ?></td>
        <td><?= $r['titulo'] ?></td>
        <td><?= $r['dias'] ?></td>
    </tr>
    <?php } ?>
    </table>


    <a href="index.php" class="btn btn-secondary">⬅ Volver</a>
</div>

</body>
</html>
