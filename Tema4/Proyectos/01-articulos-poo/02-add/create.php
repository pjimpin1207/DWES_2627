<?php

// cargar clases
require_once __DIR__ . '/class/Articulo.php';
require_once __DIR__ . '/class/Tarticulos.php';

// iniciar sesión
session_start();

// Redirigir si se accede directamente por GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: new.php');
    exit;
}

// Recoger datos del formulario
$descripcion = $_POST['descripcion'] ?? '';
$modelo      = $_POST['modelo'] ?? '';
$marca       = (int)($_POST['marca'] ?? 0);
$categorias  = $_POST['categorias'] ?? []; // Si no se marca ninguna, será un array vacío
$unidades    = (int)($_POST['unidades'] ?? 0);
$precio      = (float)($_POST['precio'] ?? 0.0);

// Generar ID automático (usamos uniqid para garantizar un identificador rápido)
$id = uniqid('art_');

// Instanciar el nuevo artículo
$nuevoArticulo = new Articulo($id, $descripcion, $modelo, $marca, $categorias, $unidades, $precio);

// Recuperar el gestor de la sesión (usando la variable 'tabla_articulos' de tu index.php)
if (isset($_SESSION['tabla_articulos'])) {
    $tabla_articulos = $_SESSION['tabla_articulos'];
} else {
    $tabla_articulos = new Tarticulos();
    $tabla_articulos->addArticulos();
}

// Añadir a la colección
$tabla_articulos->addArticulo($nuevoArticulo);

// Actualizar la sesión
$_SESSION['tabla_articulos'] = $tabla_articulos;

// Redirigir a la vista principal
header('Location: index.php');
exit;