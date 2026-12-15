<?php

/*
    Controlador: update.php
    Descripción: Recoge los datos modificados del producto por POST, actualiza la BD en una transacción y muestra el listado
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

// Recoge el ID del producto por GET
$id = (int) ($_GET['id'] ?? 0);

// Recoge los campos enviados por POST
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : null;
$stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : null;
$categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== '' ? (int) $_POST['categoria_id'] : null;
$etiquetas = $_POST['etiquetas'] ?? [];

// Instancia un objeto Producto con los nuevos datos
$producto = new Producto(
    $id,
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

try {
    if ($id <= 0) {
        throw new RuntimeException('ID de producto no válido.');
    }

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Verifica que el producto exista antes de actualizar
    if ($productoModel->readProducto($id) === null) {
        throw new RuntimeException("No se ha encontrado ningún producto con el ID $id.");
    }

    // Actualiza el producto y sus etiquetas dentro de una transacción
    if ($productoModel->updateProducto($producto, $id, is_array($etiquetas) ? $etiquetas : [])) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
    }

    // Recarga la lista actualizada de productos
    $productos = $productoModel->obtenerProductos();

    // Carga la vista principal con el listado y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}
