<?php

/**
 * filter.php
 *
 * permite filtrar la tabla articulos a partir de una expresion que se pasa por la url
 *
 * @package    CRUD Articulos
 * @author     Pablo Jimenez Pinto
 * @version    1.0
 * 
 * Tabla articulos:
 *  - id (INT)
 *  - descripcion (VARCHAR)
 *  - modelo (VARCHAR)
 *  - categorias (ARRAY)
 *  - unidades (INT)
 *  - precio (FLOAT)
 */

// Cargar librerias
require_once 'libs/functions.php';

// Models

// Negociado
// Obtener el prompt de busqueda
// filter.php?prompt=teclado
$prompt = htmlspecialchars($_GET['prompt'] ?? null);

// Validar el prompt de busqueda recibido

// Cargar el array de articulos
$articulos = get_articulo();

// Filtrar el array de articulos a traves del prompt
$aux = [];
foreach ($articulos as $articulo) {$coincidencia = false;
    
    // Recorro cada campo del articulo
    foreach ($articulo as $key =>$value) {
        // Si es un array (como las categorias), lo paso a texto
        if (is_array($value)) {
            $value = implode(' ',$value);
        }
        
        // Busco si el prompt está en el valor (sin distinguir mayúsculas/minúsculas)
        if (stripos((string)$value, $prompt) !== false) {$coincidencia = true;
            break; // Si ya lo encontró en un campo, paso al siguiente artículo
        }
    }

    if ($coincidencia) {
        $aux[] =$articulo;
    }
}

$articulos =$aux;

// cargar la vista principal para que aparezca filtrada
require_once 'views/index.view.php';