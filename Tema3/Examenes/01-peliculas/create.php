<?php
require_once 'libs/functions.php';

$peliculas = get_peliculas();

$nueva_pelicula = [
    'id' => obtener_id_nueva_pelicula($peliculas),
    'titulo' => $_POST['titulo'],
    'idioma' => $_POST['idioma'],
    'director' => $_POST['director'],
    'generos' => array_map('trim', explode(',', $_POST['generos'])),
    'año' => (int)$_POST['año'],
    'duracion' => (int)$_POST['duracion'],
    'recaudado' => (float)$_POST['recaudado']
];

$peliculas[] = $nueva_pelicula;
$total_recaudacion = array_sum(array_column($peliculas, 'recaudado'));

// Vista
require_once 'views/index.view.php';
?>