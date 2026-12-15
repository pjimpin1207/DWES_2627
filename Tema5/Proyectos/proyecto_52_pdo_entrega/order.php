<?php

/*
    Controlador: order.php
    Descripción: Ordena el listado de productos de forma ascendente según el criterio indicado por GET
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
    // Recoge el número de columna para ordenar (por defecto 1 -> Id)
    $criterio = (int) ($_GET['criterio'] ?? 1);

    // Nombres descriptivos de los criterios válidos (deben coincidir con las columnas de orderProductos)
    $criterios = [
        1 => 'Id',
        2 => 'Nombre',
        3 => 'Descripción',
        4 => 'Categoría',
        5 => 'Etiquetas',
        6 => 'Stock',
        7 => 'Precio',
    ];

    if (!isset($criterios[$criterio])) {
        $criterio = 1;
    }

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos ordenados según el criterio elegido
    $productos = $productoModel->orderProductos($criterio);

    // Define el mensaje de notificación con el criterio aplicado
    $notify = "Productos ordenados ascendentemente por {$criterios[$criterio]}";

    // Carga la vista principal mostrando la tabla ordenada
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
