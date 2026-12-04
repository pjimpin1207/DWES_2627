<?php

/*
    Ejemplo: uso de la clase mysqli_result
    Descripción: Permite mostrar el resultado de una consulta a la base de datos utilizando la clase mysqli_result.
*/

// Obliga a que se declaren los tipos de datos de las variables y parámetros de las funciones
declare(strict_types=1);

// Configuración de mysqli para lanzar excepciones
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');

// Vamos a consultar los productos pro categoria_id
$categoria_id=1;


// Consulta a la base de datos
$sql_productos = '
                    SELECT 
                        productos.id, 
                        productos.nombre, 
                        productos.descripcion, 
                        categorias.nombre AS categoria, 
                        productos.stock, 
                        productos.precio 
                    FROM productos 
                    INNER JOIN categorias ON productos.categoria_id = categorias.id
                    WHERE productos.categoria_id = ?
                    ORDER BY productos.id
                ';
$stmt = $conexion->prepare($sql_productos);

// Vinculación de parámetros a la consulta
$stmt->bind_param('i', $categoria_id);

// Ejecución de la consulta
$stmt->execute();

// Obtención del resultado
$resultado = $stmt->get_result();

// Cierre de la conexión a la base de datos
$conexion->close();

// Carga de la vista 
require_once __DIR__ . '/views/index.view.php';