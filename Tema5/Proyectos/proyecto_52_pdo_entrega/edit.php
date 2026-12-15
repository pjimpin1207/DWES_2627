<?php

/*
    Controlador: edit.php
    Descripción: Carga los datos del producto, categorías y etiquetas para mostrar el formulario de edición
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
    // Recoge el ID del producto a editar pasado por GET
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        throw new RuntimeException('ID de producto no válido.');
    }

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los datos actuales del producto
    $producto = $productoModel->readProducto($id);

    if ($producto === null) {
        throw new RuntimeException("No se ha encontrado ningún producto con el ID $id.");
    }

    // Obtiene el array asociativo de categorías para el desplegable
    $categorias = $productoModel->obtenerCategorias();

    // Obtiene el array asociativo de todas las etiquetas disponibles
    $etiquetas = $productoModel->obtenerEtiquetas();

    // Obtiene los IDs de las etiquetas actualmente asociadas al producto
    $etiquetasProducto = $productoModel->obtenerEtiquetasProducto($id);

    // Carga la vista con el formulario de edición precargado
    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    // Si ocurre un error, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}
