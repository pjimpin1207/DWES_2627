<?php

/*
    controlador: create.php
    descripción: Añade un nuevo artículo al array de artículos (POO sin encapsulamiento).
*/

// Cargamos las clases necesarias
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// Cargamos los detalles del formulario
$descripcion = $_POST['descripcion'] ?? null;
$modelo = $_POST['modelo'] ?? null;
$marca = isset($_POST['marca']) ? (int) $_POST['marca'] : null;
$categorias_seleccionadas = $_POST['categorias'] ?? [];
$unidades = isset($_POST['unidades']) ? (int) $_POST['unidades'] : null;
$precio = isset($_POST['precio']) ? (float) $_POST['precio'] : null;

// Generar id del nuevo artículo (en memoria; con BD sería autoincremental)
$id = 7;

// Creamos un nuevo artículo de la clase Articulo
$articulo = new Articulo(
    $id,
    $descripcion,
    $modelo,
    $marca !== null ? (string) $marca : null,
    $categorias_seleccionadas,
    $unidades,
    $precio
);

// Creamos un objeto de la clase Tarticulos
$tabla_articulos = new Tarticulos();

// Cargamos los datos de prueba
$tabla_articulos->addArticulos();

// Añadimos el nuevo artículo al array de artículos
$tabla_articulos->create($articulo);

// Cargamos los arrays de marcas y categorías para la vista
$marcas = Tarticulos::getMarcas();
$categorias = Tarticulos::getCategorias();

// Cargamos la tabla de artículos directamente desde la propiedad pública
$articulos = $tabla_articulos->tarticulos;

// Cargamos la vista principal de la aplicación
require_once __DIR__ . '/views/index.view.php';