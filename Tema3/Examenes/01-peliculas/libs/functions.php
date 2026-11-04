<?php

function get_peliculas() {
    return [
        [
            'id' => 1,
            'titulo' => 'El Padrino',
            'idioma' => 'Inglés',
            'director' => 'Francis Ford Coppola',
            'generos' => ['Crimen', 'Drama'],
            'año' => 1972,
            'duracion' => 175,
            'recaudado' => 245.1
        ],
        [
            'id' => 2,
            'titulo' => 'El Señor de los Anillos: El Retorno del Rey',
            'idioma' => 'Inglés',
            'director' => 'Peter Jackson',
            'generos' => ['Fantasía', 'Aventura', 'Acción'],
            'año' => 2003,
            'duracion' => 201,
            'recaudado' => 1146.0
        ],
        [
            'id' => 3,
            'titulo' => 'Parásitos',
            'idioma' => 'Coreano',
            'director' => 'Bong Joon-ho',
            'generos' => ['Suspenso', 'Comedia negra'],
            'año' => 2019,
            'duracion' => 132,
            'recaudado' => 262.7
        ],
        [
            'id' => 4,
            'titulo' => 'Interstellar',
            'idioma' => 'Inglés',
            'director' => 'Christopher Nolan',
            'generos' => ['Ciencia Ficción', 'Drama'],
            'año' => 2014,
            'duracion' => 169,
            'recaudado' => 773.8
        ],
        [
            'id' => 5,
            'titulo' => 'El Laberinto del Fauno',
            'idioma' => 'Español',
            'director' => 'Guillermo del Toro',
            'generos' => ['Fantasía', 'Drama', 'Bélico'],
            'año' => 2006,
            'duracion' => 118,
            'recaudado' => 83.8
        ],
        [
            'id' => 6,
            'titulo' => 'El viaje de Chihiro',
            'idioma' => 'Japonés',
            'director' => 'Hayao Miyazaki',
            'generos' => ['Animación', 'Fantasía', 'Aventura'],
            'año' => 2001,
            'duracion' => 125,
            'recaudado' => 395.8
        ]
    ];
}

function obtener_id_nueva_pelicula($peliculas = []) {
    if (empty($peliculas)) {
        return 1;
    }
    $max_id = 0;
    foreach ($peliculas as $pelicula) {
        if ($pelicula['id'] > $max_id) {
            $max_id = $pelicula['id'];
        }
    }
    return $max_id + 1;
}
?>