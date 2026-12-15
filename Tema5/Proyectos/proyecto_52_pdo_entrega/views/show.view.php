<!doctype html>
<html lang="es">

<head>
    <!-- Incluye metadatos y hojas de estilo de Bootstrap -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.2 - Mostrar Producto - clase PDO</title>
</head>

<body>
    <div class="container mt-3">

        <!-- Incluye la cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalles del Producto</legend>

                <form>
                    <!-- Campo: ID del producto (solo lectura) -->
                    <div class="mb-3">
                        <label for="id" class="form-label">Id:</label>
                        <input type="text" class="form-control" id="id" value="<?= htmlspecialchars((string) $producto->id, ENT_QUOTES, 'UTF-8') ?>" disabled>
                    </div>
                    <!-- Campo: Nombre del producto (solo lectura) -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" value="<?= htmlspecialchars((string) ($producto->nombre ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled>
                    </div>
                    <!-- Campo: Descripción del producto (solo lectura) -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" value="<?= htmlspecialchars((string) ($producto->descripcion ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled>
                    </div>
                    <!-- Campo: Stock disponible (solo lectura) -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" value="<?= htmlspecialchars((string) ($producto->stock ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled>
                    </div>
                    <!-- Campo: Precio formateado (solo lectura) -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="text" class="form-control" id="precio" value="<?= number_format((float) $producto->precio, 2, ',', '.') ?> €" disabled>
                    </div>
                    <!-- Campo: Categoría asignada (solo lectura) -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <input type="text" class="form-control" id="categoria" value="<?= htmlspecialchars((string) ($producto->categoria ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled>
                    </div>
                    <!-- Listado de checkboxes de etiquetas en modo solo lectura -->
                    <div class="mb-3">
                        <label class="form-label">Etiquetas:</label>
                        <div class="checkbox-group">
                            <?php foreach ($etiquetas as $etiqueta_id => $etiqueta) : ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="etiqueta_<?= $etiqueta_id ?>"
                                        <?= in_array($etiqueta_id, $etiquetasProducto) ? 'checked' : '' ?> disabled>
                                    <label class="form-check-label" for="etiqueta_<?= $etiqueta_id ?>"><?= htmlspecialchars((string) $etiqueta, ENT_QUOTES, 'UTF-8') ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <br>
                    <!-- Botón único para volver al listado -->
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
                    </div>
                </form>
            </div>
        </main>

        <!-- Incluye el pie de página y el script JS de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
