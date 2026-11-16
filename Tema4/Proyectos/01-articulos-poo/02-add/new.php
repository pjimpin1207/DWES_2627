<?php

// cargar class
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// iniciar sesión
session_start();

// Obtenemos los arrays para los selects y checkboxes dinámicos
$marcas = Tarticulos::getMarcas();
$categorias = Tarticulos::getCategorias();

require_once __DIR__ . '/views/new.view.php';