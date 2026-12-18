<?php

/*
    Controlador: edit.php
    Descripción: Carga los datos de la receta, categorías e ingredientes para mostrar el formulario de edición
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

try {
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        throw new RuntimeException('ID de receta no válido.');
    }

    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    $receta = $recetaModel->readReceta($id);

    if ($receta === null) {
        throw new RuntimeException("No se ha encontrado ninguna receta con el ID $id.");
    }

    $categorias = $recetaModel->obtenerCategorias();
    $ingredientes = $recetaModel->obtenerIngredientes();
    $dificultades = RecetaModel::DIFICULTADES;
    $ingredientesReceta = $recetaModel->obtenerIngredientesReceta($id);

    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
