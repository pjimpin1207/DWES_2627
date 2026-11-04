<?php
require_once 'libs/functions.php';


$peliculas = get_peliculas();

// Vista
require_once 'views/index.view.php';
?>