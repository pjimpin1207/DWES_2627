/*
 * Ejemplo conexion a base de datos MySQL con PHP
*/

<?php
// Estilo procedural
$conexion = mysqli_connect('localhost', 'root', '', 'dwes_tienda');
$resultado = mysqli_query($conexion, 'SELECT * FROM productos');

$var_dump = mysqli_fetch_array($resultado);

