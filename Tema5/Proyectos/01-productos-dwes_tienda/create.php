<?php

/*
    Controlador: create.php
    Descripción: Añade un nuevo producto a la tabla productos
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo ProductoModel
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

$db = null;

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método de petición no válido.');
    }

    // Recoger datos del formulario
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
    $precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : null;
    $stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : null;
    $categoriaRaw = $_POST['categoria_id'] ?? $_POST['categoria'] ?? null;
    $categoria_id = ($categoriaRaw !== null && $categoriaRaw !== '') ? (int) $categoriaRaw : null;

    if ($nombre === '' || $precio === null || $stock === null || $categoria_id === null) {
        throw new Exception('Faltan datos obligatorios para crear el producto.');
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

    // Añadir nuevo producto
    if ($productoModel->createProducto($producto)) {
        $notify = 'Producto añadido correctamente';
    } else {
        $error = 'Error al añadir el nuevo producto';
    }

    // Recargar el listado actualizado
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
