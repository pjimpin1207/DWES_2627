<?php

/*
    Controlador: delete.php
    Descripción: Elimina una receta por su ID y acrualiza
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

try {
    $id = (int) ($_GET['id'] ?? 0);

    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    if ($id <= 0) {
        $error = 'ID de receta no válido';
    } elseif ($recetaModel->deleteReceta($id)) {
        $notify = 'Receta eliminada correctamente';
    } else {
        $error = 'No se encontró la receta a eliminar';
    }

    $recetas = $recetaModel->obtenerRecetas();

    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
