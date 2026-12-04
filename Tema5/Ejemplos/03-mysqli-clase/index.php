<?php

/*
 * Ejemplo conexion a base de datos con objeto de la clase msqli
    - Base de datos: dwes_tienda
    - Usuario: user_dwes_tienda
    - Contraseña: 123456
    - Obtenertodos los productos de la tabla productos
*/

declare(strict_types=1);
// Conexion a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
// Establecer el conjunto de caracteres a UTF-8
$conexion->set_charset('utf8');
// Ejecutar la consulta para obtener todos los productos
$resultado = $conexion->query('SELECT * FROM productos');

// Mostrar el resultado de la consulta
var_dump($resultado);