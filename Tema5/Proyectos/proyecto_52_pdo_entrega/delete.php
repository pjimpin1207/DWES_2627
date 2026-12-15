<?php

/*
    Controlador: delete.php
    Descripción: Elimina un producto por su ID y muestra de nuevo el listado actualizado
*/

// Activa el tipado estricto
declare(strict_types=1);

// Incluye la configuración de la base de datos
require_once 'config/configDB.php';
// Incluye la clase de conexión a la base de datos
require_once 'class/Conexion.php';
// Incluye la entidad Producto
require_once 'class/Producto.php';
// Incluye el modelo de acceso a datos de productos
require_once 'models/ProductoModel.php';

try {
    // Recoge el ID del producto pasado por GET
    $id = (int) ($_GET['id'] ?? 0);

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Intenta eliminar el producto e informa del resultado
    if ($id <= 0) {
        $error = 'ID de producto no válido';
    } elseif ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'No se encontró el producto a eliminar';
    }

    // Recarga la lista actualizada de productos
    $productos = $productoModel->obtenerProductos();

    // Carga la vista principal con el listado y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    // Si ocurre un error (p. ej. restricción ON DELETE RESTRICT), desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}
