<?php

/*
    Controlador: filter.php
    Descripción: Filtra los productos según una expresión de búsqueda
    Parámetros en URL (método GET):
        - expresion - texto a buscar en los campos del producto
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo ProductoModel
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// Recoger expresión de búsqueda por GET
$expresion = trim((string) ($_GET['expresion'] ?? ''));
$db = null;

try {
    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Filtrar productos
    $productos = $productoModel->filterProductos($expresion);

    if ($expresion !== '') {
        $notify = 'Productos filtrados por: "' . $expresion . '"';
    } else {
        $notify = 'Mostrando todos los productos (sin filtro)';
    }

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';
} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if ($db !== null) {
        $db->cerrarConexion();
    }
}
