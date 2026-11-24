<?php

/**
 * index.php
 *
 * Página principal del proyecto CRUD de alumnos. Muestra la tabla de alumnos, donde cada alumno es un objeto de la clase Alumno.
 *
 * @package    CRUD Alumnos - Proyecto 4.3
 * @author     Pablo Jiménez Pinto
 * @version    1.0
 *
 * Tabla alumnos:
 *  - id
 *  - nombre
 *  - apellidos
 *  - email
 *  - f_nacimiento
 *  - curso
 *  - asignaturas (array)
 */

// Cargar clases
require_once __DIR__ . '/class/Alumno.php';
require_once __DIR__ . '/class/TablaAlumnos.php';

// 1. Crear un objeto de la clase TablaAlumnos
$tabla_alumnos = new TablaAlumnos();

// 2. Cargar los alumnos de prueba en el array (método estático)
$tabla_alumnos->talumnos = TablaAlumnos::addAlumnos();

// 3. Obtener el array de alumnos directamente desde la propiedad pública
$alumnos = $tabla_alumnos->talumnos;

// 4. Obtener el array de cursos - es método estático, no necesitamos crear un objeto de la clase TablaAlumnos
$cursos = TablaAlumnos::getCursos();

// 5. Obtener el array de asignaturas - es método estático, no necesitamos crear un objeto de la clase TablaAlumnos
$asignaturas = TablaAlumnos::getAsignaturas();

// Views
include __DIR__ . '/views/index.view.php';