<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Productos - clase mysqli</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content mb-5 pb-4">
                <legend>Formulario Edición de Producto</legend>

                <form action="update.php?id=<?= htmlspecialchars((string) $id) ?>" method="post">
                    <!-- nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars((string) $producto->nombre) ?>" required>
                    </div>
                    <!-- descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?= htmlspecialchars((string) $producto->descripcion) ?>" required>
                    </div>
                    <!-- Categoria -->
                    <!-- Genera dinámicamente el select de categorías a partir del array $categorias -->
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <select class="form-select" id="categoria_id" name="categoria_id" required>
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
                        <input type="number" min="0" step="1" class="form-control" id="stock" name="stock" value="<?= htmlspecialchars((string) $producto->stock) ?>" required>
                    </div>
                    <!-- precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" min="0" step="0.01" class="form-control" id="precio" name="precio" value="<?= number_format((float) $producto->precio, 2, '.', '') ?>" required>
                    </div>
                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="submit" class="btn-solid theme-primary">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
