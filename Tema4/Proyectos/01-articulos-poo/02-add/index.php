<?php

/**
 * index.php
 *
 * Página principal del proyecto CRUD de artículos. Muestra la tabla de artículos, cada artículo es un ob
 *
 * @package    CRUD Artículos
 * @author     Pablo Jimenez Pinto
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

// cargar las clases
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// iniciar  la sesión para persistir los datos entre páginas
session_start();

// Gestionar la instancia de Tarticulos mediante la sesión
if (!isset($_SESSION['tabla_articulos'])) {
    // Si no existe en sesión, creamos el objeto y cargamos los artículos de prueba
    $tabla_articulos = new Tarticulos();
    $tabla_articulos->addArticulos();
    
    // Guardamos en sesión para que esté disponible al crear uno nuevo
    $_SESSION['tabla_articulos'] = $tabla_articulos;
} else {
    // Si ya existe, lo recuperamos con todos los artículos (incluidos los nuevos)
    $tabla_articulos = $_SESSION['tabla_articulos'];
}

// 4. Obtener el array de artículos
$articulos = $tabla_articulos->getTarticulos();

// 5. Obtener el array de marcas - es metodo estático
$marcas = Tarticulos::getMarcas();

// 6. Obtener el array de categorías - es metodo estático
$categorias = Tarticulos::getCategorias();

// Views
include __DIR__ . '/views/index.view.php';