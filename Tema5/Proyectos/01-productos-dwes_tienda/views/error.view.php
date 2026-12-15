<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Error - Proyecto 5.1 - Productos - clase mysqli</title>
</head>

<body>
    <div class="container mt-3">
        <!-- cabecera del documento -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content mb-5 pb-4">
                <legend class="text-danger">Error en la aplicación</legend>

                <div class="alert alert-danger" role="alert">
                    Se ha producido una excepción durante la ejecución de la operación.
                </div>

                <?php if (isset($e) && $e instanceof Throwable): ?>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th scope="row">Mensaje</th>
                                <td><?= htmlspecialchars($e->getMessage()) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Código</th>
                                <td><?= htmlspecialchars((string) $e->getCode()) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Fichero</th>
                                <td><?= htmlspecialchars($e->getFile()) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Línea</th>
                                <td><?= htmlspecialchars((string) $e->getLine()) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Traza</th>
                                <td><pre class="mb-0"><?= htmlspecialchars($e->getTraceAsString()) ?></pre></td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>

                <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
