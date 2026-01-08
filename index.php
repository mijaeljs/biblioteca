<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="text-center mb-4">
        <h1 class="fw-bold">📚 Biblioteca Escolar</h1>
        <p class="text-muted">Sistema de control de préstamos</p>
    </div>

    <div class="row text-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">📘 Libros</h5>
                    <p>Gestionar libros y copias</p>
                    <a href="libros.php" class="btn btn-primary">Entrar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">👩‍🎓 Alumnos</h5>
                    <p>Registrar estudiantes</p>
                    <a href="alumnos.php" class="btn btn-success">Entrar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">📄 Préstamos</h5>
                    <p>Control de libros prestados</p>
                    <a href="prestamos.php" class="btn btn-warning">Entrar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mt-3">
            <div class="card shadow">
                <div class="card-body">
                    <h5>🏆 Ranking</h5>
                    <p>Libros más leídos</p>
                    <a href="ranking.php" class="btn btn-dark">Ver</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
