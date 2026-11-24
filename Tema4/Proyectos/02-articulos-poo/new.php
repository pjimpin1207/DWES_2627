<?php

/**
 * new.php
 *
 * Muestra el formulario para añadir un nuevo artículo al array de artículos.
 * No se guarda en base de datos, solo en memoria.
 *
 * @package    CRUD Artículos - Proyecto 4.2
 * @author     Pablo Jiménez Pinto
 * @version    1.0
 */

// Cargar clases
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// 1. Cargar el array de marcas (método estático)
$marcas = Tarticulos::getMarcas();

// 2. Cargar el array de categorías (método estático)
$categorias = Tarticulos::getCategorias();

// Vista del formulario de alta
include __DIR__ . '/views/new.view.php';