<?php

// Cargar libreria
require_once 'libs/functions.php';


// Obtener el indice de la pelicula
$indice = htmlspecialchars($_GET['indice'] ?? null);

// Cargar el array de peliculas
$peliculas = get_peliculas();

// Cargar los datos del formulario
$titulo = htmlspecialchars($_POST['titulo'] ?? '');
$idioma = htmlspecialchars($_POST['idioma'] ?? '');
$director = htmlspecialchars($_POST['director'] ?? '');
$generos = htmlspecialchars($_POST['generos'] ?? '');
$año = htmlspecialchars($_POST['año'] ?? '');
$duracion = htmlspecialchars($_POST['duracion'] ?? '');
$recaudado = htmlspecialchars($_POST['recaudado'] ?? '');

// Crear array asociativo
$edit_pelicula = [
    'id' => $peliculas[$indice]['id'],
    'titulo' => $titulo,
    'idioma' => $idioma,
    'director' => $director,
    'generos' => explode(', ', $generos),
    'año' => (int)$año,
    'duracion' => (int)$duracion,
    'recaudado' => (float)$recaudado
];

// Actualizar la película en el array de pelicula
$peliculas[$indice] = $edit_pelicula;

// Cargo la vista principal actualizada
require_once 'views/index.view.php';