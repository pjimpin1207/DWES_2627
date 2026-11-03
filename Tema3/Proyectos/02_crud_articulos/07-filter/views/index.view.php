<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proyecto 3.2 - CRUD Artículos</title>

    <!-- css bootstrap 6.0 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">

    <!-- icons bootstrap 1.13.2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>

<body>
    <!-- capa principal de la aplicación -->
    <div class="container mt-3">

        <!-- cabecera de la aplicación -->
        <header class="bg-primary text-white p-3 mb-3">
            <i class="bi bi-stack"></i>
            <span class="fs-6">Proyecto 3.2 - CRUD Artículos</span>
        </header>

        <!-- Menú principal de la aplicación -->
        <nav class="navbar md:navbar-expand bg-1">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Artículos</a>
                <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer"
                    data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon" aria-hidden="true"></span>
                </button>
                <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
                    <div class="drawer-header">
                        <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                    </div>
                    <div class="drawer-body mb-2 md:mb-0">
                        <ul class="nav navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="index.php">Listado</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="new.php">Nuevo</a>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                                    Ordenar
                                </button>
                                <div class="menu">
                                    <a class="menu-item" href="order.php?criterio=id">id</a>
                                    <a class="menu-item" href="order.php?criterio=descripcion">descripción</a>
                                    <a class="menu-item" href="order.php?criterio=modelo">modelo</a>
                                    <a class="menu-item" href="order.php?criterio=categorias">categorías</a>
                                    <a class="menu-item" href="order.php?criterio=unidades">unidades</a>
                                    <a class="menu-item" href="order.php?criterio=precio">precio</a>
                                </div>
                            </li>
                        </ul>
                        
                        <!-- Formulario de filtro de Artículos -->
                        <form class="hstack gap-2" role="search" action="filter.php" method="get">
                            <input class="form-control" type="search" placeholder="Search" aria-label="Search"
                                name="prompt" value="<?= htmlspecialchars($_GET['prompt'] ?? '') ?>" />
                            <button class="btn-solid btn-icon theme-secondary" type="submit">
                                <svg class="bi" width="16" height="16">
                                    <use href="#search" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </dialog>
            </div>
        </nav>

        <!-- contenido principal de la aplicación -->
        <main>
            <div class="content">

                <legend>Tabla de artículos</legend>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col" class="text-end">ID</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Modelo</th>
                                <th scope="col">Categorías</th>
                                <th scope="col" class="text-end">Unidades</th>
                                <th scope="col" class="text-end">Precio</th>
                                <th scope="col" class="text-end">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($articulos)): ?>
                                <?php foreach ($articulos as $indice => $articulo): ?>
                                <tr>
                                    <th scope="row" class="text-end">
                                        <?= $articulo['id'] ?>
                                    </th>
                                    <td>
                                        <?= htmlspecialchars($articulo['descripcion']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($articulo['modelo']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(implode(', ', $articulo['categorias'])) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= $articulo['unidades'] ?>
                                    </td>
                                    <td class="text-end">
                                        <?= number_format((float) $articulo['precio'], 2, ',', '.') ?> €
                                    </td>

                                    <!-- Botones de acciones -->
                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            <!-- Botón Ver -->
                                            <a href="show.php?indice=<?= $indice ?>" class="btn btn-info btn-sm" title="Ver artículo">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <!-- Botón Modificar -->
                                            <a href="edit.php?indice=<?= $indice ?>" class="btn btn-warning btn-sm" title="Modificar artículo">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <!-- Botón Eliminar -->
                                            <form action="delete.php" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que quieres eliminar este artículo?');">
                                                <input type="hidden" name="indice" value="<?= $indice ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar artículo">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No se encontraron artículos con ese filtro.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="7" class="text-end fw-bold">
                                    Total de artículos: <?= isset($articulos) ? count($articulos) : 0 ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </main>

        <!-- pie de página de la aplicación -->
        <footer class="footer mt-auto py-3 fixed-bottom bg-light">
            <div class="container">
                <span class="text-muted">&copy; 2026
                    Pablo Jiménez Pinto - DWES - 2º DAW - Curso 26/27
                </span>
            </div>
        </footer>

        <!-- js bootstrap básico 6.0 -->
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous">
        </script>

    </div>
</body>

</html>