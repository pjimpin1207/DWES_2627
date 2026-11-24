<?php

/*
    controlador: update.php
    descripción: Actualiza los detalles de un artículo en la tabla de artículos (POO sin encapsulamiento).
    parámetro GET:
        - id: identificador del artículo a editar.
*/

// Cargar las clases necesarias
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// 1. Obtener id del artículo a editar desde la URL
$id = (int) ($_GET['id'] ?? 0);

// 2. Extraer los datos del formulario de edición enviados por POST
$descripcion = $_POST['descripcion'] ?? null;
$modelo = $_POST['modelo'] ?? null;
$marca = isset($_POST['marca']) ? (int) $_POST['marca'] : null;
$categorias_seleccionadas = $_POST['categorias'] ?? [];
$unidades = isset($_POST['unidades']) ? (int) $_POST['unidades'] : null;
$precio = isset($_POST['precio']) ? (float) $_POST['precio'] : null;

// 3. Crear un nuevo objeto de la clase Articulo con los datos actualizados
$articulo_actualizado = new Articulo(
    $id,
    $descripcion,
    $modelo,
    $marca !== null ? (string) $marca : null,
    $categorias_seleccionadas,
    $unidades,
    $precio
);

// 4. Crear objeto de la clase Tarticulos
$tabla_articulos = new Tarticulos();

// 5. Cargar los datos de prueba en la tabla de artículos
$tabla_articulos->addArticulos();

// 6. Obtener índice del artículo a editar
$indice = $tabla_articulos->getIndiceById($id);

// 7. Actualizar el artículo en la tabla de artículos si existe
if ($indice !== null) {
    $tabla_articulos->update($indice, $articulo_actualizado);
}

// 8. Cargar la tabla de artículos actualizada directamente desde la propiedad pública
$articulos = $tabla_articulos->tarticulos;

// 9. Cargar la lista de marcas y categorías para la vista principal
$marcas = Tarticulos::getMarcas();
$categorias = Tarticulos::getCategorias();

// 10. Cargar la vista principal de la aplicación
require_once __DIR__ . '/views/index.view.php';