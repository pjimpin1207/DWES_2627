<?php

/*
    Controlador: new.php
    Descripción: Muestra formulario en blanco para añadir nuevo producto
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo ProductoModel
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

$db = null;

try {
    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo pasando la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtener las categorías para generar la lista desplegable dinámica
    $categorias = $productoModel->obtenerCategorias();

    // Crear un objeto de la clase Producto inicializado a null
    $producto = new Producto();

    // Carga de la vista
    require_once __DIR__ . '/views/new.view.php';
} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if ($db !== null) {
        $db->cerrarConexion();
    }
}
