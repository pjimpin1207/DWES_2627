<?php

/*
    Controlador: update.php
    Descripción: Actualiza los detalles de un producto
    Parámetros en URL (método GET):
        - id - producto que quiero actualizar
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
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método de petición no válido.');
    }

    if ($id <= 0) {
        throw new Exception('Identificador de producto no válido.');
    }

    // Recoger datos del formulario
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
    $precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : null;
    $stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : null;
    $categoriaRaw = $_POST['categoria_id'] ?? $_POST['categoria'] ?? null;
    $categoria_id = ($categoriaRaw !== null && $categoriaRaw !== '') ? (int) $categoriaRaw : null;

    if ($nombre === '' || $precio === null || $stock === null || $categoria_id === null) {
        throw new Exception('Faltan datos obligatorios para actualizar el producto.');
    }

    // Creo un objeto de la clase Producto a partir de los detalles del formulario
    $producto = new Producto(
        null,
        $nombre,
        $descripcion,
        $precio,
        $stock,
        $categoria_id
    );

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Actualizo el producto
    if ($productoModel->updateProducto($producto, $id)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
    }

    // Recargo el listado actualizado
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
