<?php

/*
    controlador: delete.php
    descripción: Elimina un artículo de la tabla a partir de su id y muestra el listado actualizado.
    parámetro URL (GET):
        - id: identificador del artículo a eliminar.
*/

// Cargar las clases necesarias
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// 1. Obtener id del artículo a eliminar desde la URL y convertirlo a entero
$id = (int) ($_GET['id'] ?? 0);

// 2. Crear objeto de la clase Tarticulos
$tabla_articulos = new Tarticulos();

// 3. Cargar los datos de prueba en la tabla de artículos
$tabla_articulos->addArticulos();

// 4. Obtener el índice del artículo a eliminar a partir de su id
$indice = $tabla_articulos->getIndiceById($id);

// 5. Eliminar el artículo de la tabla si existe
if ($indice !== null) {
    $tabla_articulos->delete($indice);
}

// 6. Cargar la tabla de artículos actualizada directamente desde la propiedad pública
$articulos = $tabla_articulos->tarticulos;

// 7. Cargar las marcas y categorías para la vista principal
$marcas = Tarticulos::getMarcas();
$categorias = Tarticulos::getCategorias();

// 8. Cargar la vista principal con el listado resultante
require_once __DIR__ . '/views/index.view.php';