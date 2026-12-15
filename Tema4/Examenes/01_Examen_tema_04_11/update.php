<?php

// cargar clases
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

$id = (int) ($_GET['id'] ?? 0);

$tabla_libros = new TablaLibros();
$tabla_libros->addLibros();

$indice = $tabla_libros->getIndiceById($id);
$libro = ($indice !== null) ? $tabla_libros->read($indice) : null;

$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

require_once __DIR__ . '/views/edit.view.php';