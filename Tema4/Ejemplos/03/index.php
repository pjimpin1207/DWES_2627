<?php
// Ruta absoluta
require_once __DIR__ . '/class/Cliente.php';

//Crear un objeto de la clase Cliente con los valores
//InfoSierra, Ubrique, 45678567C
$c1 = new Cliente('InfoSierra', 'Ubrique', '45678567C');

var_dump($c1);

echo $c1->getNombre();
echo "<br>"; 
echo $c1->getPoblacion();
echo "<br>";
echo $c1->getDni();
echo "<br>";