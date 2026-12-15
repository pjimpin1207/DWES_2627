<?php

/*
    Controlador: edit.php
    Descripción: Muestra un formulario con los detalles del producto seleccionado
    Parámetros en URL (método GET):
        - id - producto que quiero editar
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

    // Obtener objeto del producto a editar
    $producto = $productoModel->readProducto($id);

    if ($producto === null) {
        throw new Exception('No se ha encontrado el producto solicitado.');
    }

    // Obtener las categorías para el desplegable
    $categorias = $productoModel->obtenerCategorias();

    // Carga de la vista
    require_once __DIR__ . '/views/edit.view.php';
} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if ($db !== null) {
        $db->cerrarConexion();
    }
}
