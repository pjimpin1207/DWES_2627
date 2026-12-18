<?php

/*
    Controlador: update.php
    Descripción: Recoge los datos actualizados de la receta por POST y los actualiza
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

$id = (int) ($_GET['id'] ?? 0);

$titulo = trim((string) ($_POST['titulo'] ?? ''));
$descripcion = trim((string) ($_POST['descripcion'] ?? ''));
$tiempo_minutos = (int) ($_POST['tiempo_minutos'] ?? 0);
$raciones = (int) ($_POST['raciones'] ?? 1);
$dificultad = (string) ($_POST['dificultad'] ?? 'facil');
$categoria_id = (int) ($_POST['categoria_id'] ?? 0);
$ingredientes = $_POST['ingredientes'] ?? [];

$receta = new Receta(
    $id,
    $titulo,
    $descripcion,
    $tiempo_minutos,
    $raciones,
    $dificultad,
    $categoria_id
);

try {
    if ($id <= 0) {
        throw new RuntimeException('ID de receta no válido.');
    }

    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    if ($recetaModel->readReceta($id) === null) {
        throw new RuntimeException("No se ha encontrado ninguna receta con el ID $id.");
    }

    if ($recetaModel->updateReceta($receta, $id, is_array($ingredientes) ? $ingredientes : [])) {
        $notify = 'Receta actualizada correctamente';
    } else {
        $error = 'Error al actualizar la receta';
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
