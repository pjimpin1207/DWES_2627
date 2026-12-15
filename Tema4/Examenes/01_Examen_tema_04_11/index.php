<?php

require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

$tabla_libros = new TablaLibros();
$tabla_libros->addLibros();

$libros = $tabla_libros->Tlibros;
$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

require_once __DIR__ . '/views/index.view.php';