<?php

// cargar clases
require_once __DIR__ . '/class/Libro.php';
require_once __DIR__ . '/class/TablaLibros.php';

$categorias = TablaLibros::getCategorias();
$etiquetas = TablaLibros::getEtiquetas();

// cargar vista
require_once __DIR__ . '/views/new.view.php';