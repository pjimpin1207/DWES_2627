<?php

/*
    Controlador: filter.php
    Descripción: Filtra el listado de productos a partir de una expresión de búsqueda enviada por GET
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
    // Recoge la expresión de búsqueda enviada por GET eliminando espacios sobrantes
    $expresion = trim((string) ($_GET['expresion'] ?? ''));

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos filtrados por la expresión
    $productos = $productoModel->filterProductos($expresion);

    // Define el mensaje de notificación indicando la expresión filtrada
    $notify = $expresion !== ''
        ? "Resultados filtrados por la expresión: '" . htmlspecialchars($expresion, ENT_QUOTES, 'UTF-8') . "'"
        : 'Mostrando todos los productos (expresión de búsqueda vacía)';

    // Carga la vista principal mostrando los productos filtrados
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
