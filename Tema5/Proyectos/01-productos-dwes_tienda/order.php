<?php

/*
    Controlador: order.php
    Descripción: Ordena los productos de forma ascendente según el criterio indicado
    Parámetros en URL (método GET):
        - criterio - número de columna (1: id, 2: nombre, 3: descripcion, 4: categoria, 5: stock, 6: precio)
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo ProductoModel
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// Recoger criterio por GET
$criterio = (int) ($_GET['criterio'] ?? 1);
$db = null;

try {
    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Obtener los productos ordenados
    $productos = $productoModel->orderProductos($criterio);

    $nombresCriterio = [
        1 => 'Id',
        2 => 'Nombre',
        3 => 'Descripción',
        4 => 'Categoría',
        5 => 'Stock',
        6 => 'Precio',
    ];

    $notify = 'Productos ordenados por ' . ($nombresCriterio[$criterio] ?? 'Id');

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';
} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if ($db !== null) {
        $db->cerrarConexion();
    }
}
