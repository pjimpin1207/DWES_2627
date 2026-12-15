
<?php

require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

$titulo = $_POST['titulo'] ?? null;
$fecha_publicacion = $_POST['fecha_publicacion'] ?? null;
$autor = $_POST['autor'] ?? null;
$categoria = isset($_POST['categoria']) ? (int) $_POST['categoria'] : null;
$etiquetas_seleccionadas = $_POST['etiquetas'] ?? [];
$numero_paginas = isset($_POST['numero_paginas']) ? (int) $_POST['numero_paginas'] : null;
$stock = isset($_POST['stock']) ? (int) $_POST['stock'] : null;
$precio = isset($_POST['precio']) ? (float) $_POST['precio'] : null;

$id = 6;

$libro = new Libro(
    $id,
    $titulo,
    $fecha_publicacion,
    $autor,
    $categoria,
    $etiquetas_seleccionadas,
    $numero_paginas,
    $stock,
    $precio
);

$tabla_libros = new TablaLibros();
$tabla_libros->addLibros();
$tabla_libros->create($libro);

$libros = $tabla_libros->Tlibros;
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

require_once __DIR__ . '/views/index.view.php';