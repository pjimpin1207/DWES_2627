<?php

/*
 * Ejemplo: Uso de la clase mysqli_result
 * Descripcion: Permite mostrar el resultado de una consulta de la base de datos
*/

declare(strict_types=1);
// Conexion a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');
// No hace falta comprobar si hay errores en la conexión, ya que se ha configurado por defecto que mysqli lance una excepción en caso de error de conexión
// Establecer el conjunto de caracteres a UTF-8
$conexion->set_charset('utf8');
// Ejecutar la consulta para obtener todos los productos
$resultado = $conexion->query('SELECT * FROM productos');

// Mostrar el resultado de la consulta
var_dump($resultado);

// Mostrar el resultado de la consulta
echo "Numero de filas: " . $resultado->num_rows . "<br>";

// Obtener array de resultados
$array_productos = $resultado->fetch_all(MYSQLI_ASSOC);

// Mostrar el array de resultados
echo "<pre>";
print_R($array_productos);

// Obtener array de resultados con while
echo "<h3>Resultados con while:</h3>";
while ($fila = $resultado->fetch_assoc()) {
    echo "ID: " . $fila['id'] . " - Nombre: " . $fila['nombre'] . " - Precio: " . $fila['precio'] . "<br>";
}
