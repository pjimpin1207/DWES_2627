<?php

/**
 * order.php
 *
 * permite ordenar artículos por los diferentes criterios
 *
 * @package    CRUD Artículos
 * @author     Pablo Jimenez Pinto
 * @version    1.0
 * 
 * Tabla articulos:
 *  - id (INT, PRIMARY KEY, AUTO_INCREMENT)
 *  - titulo (VARCHAR(255))
 *  - autor (VARCHAR(255))
 *  - editorial (VARCHAR(255))
 *  - generos 
 *  - precio 
*/

// Cargar librerias
require_once 'libs/functions.php';

// Models

// Negociado
// Obtener el criterio de ordenacion
// order.php?criterio=titulo = ordenar la tabla de articulos por titulo
$criterio = htmlspecialchars($_GET['criterio'] ?? 'id');

// Validar el criterio recibido
// Cambia esto por tus claves reales
$criterios_validos = ['id', 'descripcion', 'marca', 'modelo', 'precio'];
if (!in_array($criterio, $criterios_validos)) {
    $criterio = 'id';
}

// Cargar el array de articulos
$articulos = get_articulo();

// Ordenar el array de articulos segun el criterio recibido
$array_criterio = array_column($articulos, $criterio);
array_multisort($array_criterio, SORT_ASC, $articulos);

// Cargar la vista principal para mostrar ya ordenado
require_once 'views/index.view.php';