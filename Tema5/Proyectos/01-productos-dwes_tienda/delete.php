<?php

/*
    Controlador: delete.php
    Descripción: Elimina un producto de la tabla productos
    Parámetros en URL (método GET):
        - id - identificador del producto a eliminar
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo ProductoModel
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

// Obtengo el id del producto
$id = (int) ($_GET['id'] ?? 0);
$db = null;

try {
    if ($id <= 0) {
        throw new Exception('Identificador de producto no válido.');
    }

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Eliminar el producto
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'No se ha encontrado el producto a eliminar';
    }

    // Volver a cargar el listado de productos
    $productos = $productoModel->obtenerProductos();

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';
} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if ($db !== null) {
        $db->cerrarConexion();
    }
}
