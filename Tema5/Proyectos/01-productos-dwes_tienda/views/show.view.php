<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Productos - Detalle Producto</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content mb-5 pb-4">
                <legend>Detalles del Producto</legend>

                <form>
                    <!-- id -->
                    <div class="mb-3">
                        <label for="id" class="form-label">Id:</label>
                        <input type="text" class="form-control" id="id" name="id" value="<?= htmlspecialchars((string) $producto->id) ?>" disabled>
                    </div>
                    <!-- nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars((string) $producto->nombre) ?>" disabled>
                    </div>
                    <!-- descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?= htmlspecialchars((string) $producto->descripcion) ?>" disabled>
                    </div>
                    <!-- categoría -->
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <select class="form-select" id="categoria_id" name="categoria_id" disabled>
                            <?php foreach ($categorias as $categoria) : ?>
                                <option value="<?= htmlspecialchars((string) $categoria['id']) ?>" <?= ($producto->categoria_id == $categoria['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string) $categoria['categoria']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" name="stock" value="<?= htmlspecialchars((string) $producto->stock) ?>" disabled>
                    </div>
                    <!-- precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?= number_format((float) $producto->precio, 2, '.', '') ?>" disabled>
                    </div>
                    <br>
                    <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
