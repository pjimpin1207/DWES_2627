<?php

// Cargar librerias
require_once 'libs/functions.php';



// Obtener el indice de la pelicula a editar desde la URL
$indice = htmlspecialchars($_GET['indice'] ?? $_GET['id'] ?? null);


// Cargar el array de películas
$peliculas = get_peliculas();


// obtenre la pelicula a editar
$pelicula = $peliculas[$indice];

// convertir el array de genero a string para mostrarlo en el input del formulario
$generos_string = implode(', ', $pelicula['generos']);

// cargar la vista
require_once 'views/edit.view.php';