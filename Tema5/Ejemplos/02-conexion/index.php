<?php

/*
 * Ejemplo conexion a base de datos MySQL con estilo procedural
    - Base de datos: dwes_tienda
    - Usuario: user_dwes_tienda
    - Contraseña: 123456
    - Obtenertodos los productos de la tabla productos
*/

/*
    Parametros de conexión:
    - Servidor: localhost
    - Usuario: user_dwes_tienda
    - Contraseña: 123456
    - Base de datos: dwes_tienda
*/

$conexion = mysqli_connect('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
$resultado = mysqli_query($conexion, 'SELECT * FROM productos');

var_dump($resultado);