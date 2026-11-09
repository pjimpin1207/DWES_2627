<?php
require_once 'class/Cliente.php'; 

// Creamos un objeto de la clase Cliente
$c1 = new Cliente();

var_dump($c1);

$c1->setNombre("Pepe");
$c1->SetPoblacion("Madrid"); 
$c1->setDni("12345678Z");

var_dump($c1);
echo $c1->getNombre();
echo "<br>"; 
echo $c1->getPoblacion();
echo "<br>";
echo $c1->getDni();
echo "<br>";