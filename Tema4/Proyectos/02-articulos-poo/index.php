<?php

/**
 * index.php
 *
 * Página principal del proyecto CRUD de artículos (POO sin encapsulamiento).
 * Muestra la tabla de artículos, donde cada artículo es un objeto de la clase Articulo.
 *
 * @package    CRUD Artículos - Proyecto 4.2
 * @author     Pablo Jiménez Pinto
 * @version    1.0
 *
 * Tabla artículos:
 *  - id
 *  - descripcion
 *  - modelo
 *  - marca
 *  - categorias (array)
 *  - unidades
 *  - precio
 */

// Cargar clases
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// 1. Crear un objeto de la clase Tarticulos
$tabla_articulos = new Tarticulos();

// 2. Añadir artículos de prueba al array
$tabla_articulos->addArticulos();

// 3. Obtener el array de artículos directamente desde la propiedad pública
$articulos = $tabla_articulos->tarticulos;

// 4. Obtener el array de marcas (método estático)
$marcas = Tarticulos::getMarcas();

// 5. Obtener el array de categorías (método estático)
$categorias = Tarticulos::getCategorias();

// Vista principal
include __DIR__ . '/views/index.view.php';