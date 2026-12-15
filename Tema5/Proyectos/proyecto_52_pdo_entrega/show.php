<?php

/*
    Controlador: show.php
    Descripción: Obtiene los detalles completos de un producto y carga la vista de solo lectura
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

    if ($id <= 0) {
        throw new RuntimeException('ID de producto no válido.');
    }

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los detalles del producto (incluyendo nombre de categoría y etiquetas)
    $producto = $productoModel->showProducto($id);

    if ($producto === null) {
        throw new RuntimeException("No se ha encontrado ningún producto con el ID $id.");
    }

    // Obtiene todas las etiquetas y las asignadas al producto para mostrar los checkboxes deshabilitados
    $etiquetas = $productoModel->obtenerEtiquetas();
    $etiquetasProducto = $productoModel->obtenerEtiquetasProducto($id);

    // Carga la vista de detalle en modo solo lectura
    require_once __DIR__ . '/views/show.view.php';

} catch (Exception $e) {
    // Si ocurre un error, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}
