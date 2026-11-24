<?php

/*
    controlador: edit.php
    
    descripción: Muestra el formulario de edición de un alumno.

    parámetro GET:
        - id: identificador del alumno a editar.
*/

// Cargar las clases necesarias
require_once __DIR__ . '/class/Alumno.php';
require_once __DIR__ . '/class/TablaAlumnos.php';

// 1. Obtener id del alumno a editar desde la URL
$id = (int) ($_GET['id'] ?? 0);

// 2. Crear objeto de la clase TablaAlumnos
$tabla_alumnos = new TablaAlumnos();

// 3. Cargar los datos en la tabla de alumnos
$tabla_alumnos->talumnos = TablaAlumnos::addAlumnos();

// 4. Obtener el índice del alumno y buscar el objeto con read()
$indice = $tabla_alumnos->getIndiceById($id);
$alumno = ($indice !== null) ? $tabla_alumnos->read($indice) : null;

// 5. Cargar los cursos y asignaturas para el formulario
$cursos = TablaAlumnos::getCursos();
$asignaturas = TablaAlumnos::getAsignaturas();

// 6. Cargar la vista del formulario de edición
require_once __DIR__ . '/views/edit.view.php';