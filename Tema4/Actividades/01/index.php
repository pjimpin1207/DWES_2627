<?php
// Cargar la clase Alumno
require_once __DIR__ . '/class/Alumno.php';

// crear  objeto con atributos null
$alumnoVacio = new Alumno();

// crear  objeto pasando los valores como parámetros
$alumnoLleno = new Alumno(
    1,
    'Pablo',
    'Jiménez Pinto',
    'Ubrique',
    'pablo@gmail.com',
    '600123456',
    '2º DAW'
);

// usar métodos getters y setters en el objeto inicializado a null
$alumnoVacio->setId(2);
$alumnoVacio->setNombre('Pepa');
$alumnoVacio->setApellidos('García');
$alumnoVacio->setCurso('1º DAW');

// imprimir los resultados para comprobarlos
echo "<h3>Alumno  mediante Setters:</h3>";
echo "ID: " . htmlspecialchars((string)$alumnoVacio->getId()) . "<br>";
echo "Nombre: " . htmlspecialchars($alumnoVacio->getNombre() . ' ' . $alumnoVacio->getApellidos()) . "<br>";
echo "Curso: " . htmlspecialchars($alumnoVacio->getCurso()) . "<br>";

echo "<h3>Alumno  mediante Constructor:</h3>";
echo "ID: " . htmlspecialchars((string)$alumnoLleno->getId()) . "<br>";
echo "Nombre: " . htmlspecialchars($alumnoLleno->getNombre() . ' ' . $alumnoLleno->getApellidos()) . "<br>";
echo "Curso: " . htmlspecialchars($alumnoLleno->getCurso()) . "<br>";