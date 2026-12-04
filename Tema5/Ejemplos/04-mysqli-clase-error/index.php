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
$conexion = new mysqli('localhost', 'user_dwes_tienda', '12345', 'dwes_tienda');

// Ya no es necesario a partit de la version de PHP 8.3 ya que mysqli lanza una excepción en caso de error de conexión
if ($conexion->connect_errno) {
 die("Error de conexión: " . $conexion->connect_error);
 exit();
}
// Establecer el conjunto de caracteres a UTF-8
$conexion->set_charset('utf8');
// Ejecutar la consulta para obtener todos los productos
$resultado = $conexion->query('SELECT * FROM productos');

// Mostrar el resultado de la consulta
var_dump($resultado);