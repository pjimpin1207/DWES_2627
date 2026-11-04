<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Examen 3.1 - Editar Película</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-3">
        <header class="bg-primary text-white p-3 mb-3">
            <span class="fs-6">Examen 3.1 - Editar Película</span>
        </header>

        <main>
            <div class="content">
                <legend>Formulario Editar Película</legend>

                <form action="update.php?indice=<?= $indice ?>" method="POST">

                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título:</label>
                        <input type="text" class="form-control" name="titulo" id="titulo"
                            value="<?= $pelicula['titulo'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="idioma" class="form-label">Idioma:</label>
                        <input type="text" class="form-control" name="idioma" id="idioma"
                            value="<?= $pelicula['idioma'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="director" class="form-label">Director:</label>
                        <input type="text" class="form-control" name="director" id="director"
                            value="<?= $pelicula['director'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="generos" class="form-label">Géneros (separados por comas):</label>
                        <input type="text" class="form-control" name="generos" id="generos"
                            value="<?= $generos_string ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="año" class="form-label">Año:</label>
                        <input type="number" class="form-control" name="año" id="año" value="<?= $pelicula['año'] ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="duracion" class="form-label">Duración (minutos):</label>
                        <input type="number" class="form-control" name="duracion" id="duracion"
                            value="<?= $pelicula['duracion'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="recaudado" class="form-label">Recaudación (M$):</label>
                        <input type="number" step="0.01" class="form-control" name="recaudado" id="recaudado"
                            value="<?= $pelicula['recaudado'] ?>" required>
                    </div>

                    <br>
                    <a class="btn-solid theme-danger btn btn-danger" href="index.php" role="button">Cancelar</a>
                    <button type="submit" class="btn-solid theme-primary btn btn-primary">Actualizar Pelicula</button>
                </form>
            </div>
        </main>
    </div>
</body>

</html>