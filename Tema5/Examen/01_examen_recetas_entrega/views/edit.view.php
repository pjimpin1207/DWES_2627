<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Editar receta</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main class="mb-5 pb-4">
            <h1 class="h4 mb-4">Formulario para editar Receta</h1>

            <form action="update.php?id=<?= (int) $receta->id ?>" method="post">
                <!-- id (solo lectura) -->
                <div class="mb-3">
                    <label for="id" class="form-label">Id:</label>
                    <input type="text" class="form-control" id="id" name="id"
                        value="<?= htmlspecialchars((string) $receta->id, ENT_QUOTES, 'UTF-8') ?>" readonly>
                </div>

                <!-- título -->
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título:</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" maxlength="120"
                        value="<?= htmlspecialchars((string) ($receta->titulo ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <!-- descripción -->
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion"
                        value="<?= htmlspecialchars((string) ($receta->descripcion ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <!-- tiempo en minutos -->
                <div class="mb-3">
                    <label for="tiempo_minutos" class="form-label">Tiempo (minutos):</label>
                    <input type="number" min="1" step="1" class="form-control" id="tiempo_minutos" name="tiempo_minutos"
                        value="<?= htmlspecialchars((string) ($receta->tiempo_minutos ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <!-- raciones -->
                <div class="mb-3">
                    <label for="raciones" class="form-label">Raciones:</label>
                    <input type="number" min="1" step="1" class="form-control" id="raciones" name="raciones"
                        value="<?= htmlspecialchars((string) ($receta->raciones ?? 1), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <!-- dificultad -->
                <div class="mb-3">
                    <label for="dificultad" class="form-label">Dificultad:</label>
                    <select class="form-select" id="dificultad" name="dificultad">
                        <option value="">Dificultad</option>
                        <?php foreach ($dificultades as $valor => $texto) : ?>
                            <option value="<?= htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8') ?>"
                                <?= ($valor === ($receta->dificultad ?? '')) ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- categoría -->
                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría:</label>
                    <select class="form-select" id="categoria_id" name="categoria_id">
                        <option value="">Categoria</option>
                        <?php foreach ($categorias as $id_categoria => $categoria) : ?>
                            <option value="<?= (int) $id_categoria ?>"
                                <?= ((int) $id_categoria === (int) ($receta->categoria_id ?? 0)) ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string) $categoria, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- ingredientes -->
                <div class="mb-3">
                    <label class="form-label d-block">Ingredientes:</label>
                    <div class="d-flex flex-wrap gap-3">
                        <?php foreach ($ingredientes as $id_ingrediente => $ingrediente) : ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="ingredientes[]"
                                    id="ingrediente_<?= (int) $id_ingrediente ?>"
                                    value="<?= (int) $id_ingrediente ?>"
                                    <?= in_array($id_ingrediente, $ingredientesReceta ?? [], true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="ingrediente_<?= (int) $id_ingrediente ?>">
                                    <?= htmlspecialchars((string) $ingrediente, ENT_QUOTES, 'UTF-8') ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- botones -->
                <div class="btn-group" role="group">
                    <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                    <button type="reset" class="btn-solid theme-warning">Restablecer</button>
                    <button type="submit" class="btn-solid theme-primary">Actualizar Receta</button>
                </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>