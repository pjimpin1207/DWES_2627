<!doctype html>

<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6.0</title>

    <!-- css bootstrap 6.0 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">

    <!-- icons bootstrap 1.13.2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

</head>

<body>

    <div class="container mt-3">

        <header class="bg-primary text-white p-3 mb-3">
            <i class="bi bi-stack"></i>
            <span class="fs-6">Proyecto 3.2 - CRUD Artículos</span>
        </header>

        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-3">
            <div class="container-fluid">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Listado</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="new.php">Nuevo</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="order.php?criterio=id">Ordenar</a>
                    </li>

                </ul>
            </div>
        </nav>

        <main>
            <div class="content">

                <table class="table table-striped table-hover">

                    <thead>
                        <tr>
                            <th scope="col" class="text-end">
                                <a href="order.php?criterio=id">ID</a>
                            </th>

                            <th scope="col">
                                <a href="order.php?criterio=descripcion">Descripción</a>
                            </th>

                            <th scope="col">
                                <a href="order.php?criterio=modelo">Modelo</a>
                            </th>

                            <th scope="col">
                                <a href="order.php?criterio=categorias">Categorías</a>
                            </th>

                            <th scope="col">
                                <a href="order.php?criterio=unidades">Unidades</a>
                            </th>

                            <th scope="col">
                                <a href="order.php?criterio=precio">Precio</a>
                            </th>

                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($articulos as $indice => $articulo): ?>

                        <tr>
                            <th scope="row" class="text-end">
                                <?= $articulo['id'] ?>
                            </th>

                            <td><?= $articulo['descripcion'] ?></td>

                            <td><?= $articulo['modelo'] ?></td>

                            <td><?= implode(', ', $articulo['categorias']) ?></td>

                            <td><?= $articulo['unidades'] ?></td>

                            <td><?= $articulo['precio'] ?></td>

                            <td>
                                <a href="show.php?indice=<?= $indice ?>" class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="edit.php?indice=<?= $indice ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="delete.php" method="POST" class="d-inline"
                                    onsubmit="return confirm('¿Desea eliminar este artículo?')">

                                    <input type="hidden" name="indice" value="<?= $indice ?>">

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="7" class="text-end fw-bold">
                                Total de artículos: <?= count($articulos) ?>
                            </td>
                        </tr>
                    </tfoot>

                </table>

            </div>
        </main>

        <footer class="footer mt-auto py-3 fixed-bottom bg-light">
            <div class="container">
                <span class="text-muted">
                    &copy; 2026 Pablo Jimenez Pinto - DWES - 2º DAW - Curso 26/27
                </span>
            </div>
        </footer>

        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous">
        </script>

    </div>

</body>

</html>