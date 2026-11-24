<?php

/*
    Archivo: TablaAlumnos.php
    Descripción: Clase TablaAlumnos, se trata de un array de objetos de la clase Alumno.
    Características: POO sin encapsulamiento.
    Atributos:
        - talumnos []
    Métodos:
        - constructor
        - create()
        - read()
        - update()
        - delete()
        - addAlumnos()
        - getCursos()
        - getAsignaturas()
        - getIndiceById()
        - indices_asignaturas_a_nombres()
*/

// Tabla que va a contener un array de objetos de la clase Alumno
class TablaAlumnos
{
    public ?array $talumnos;

    public function __construct()
    {
        $this->talumnos = [];
    }

    /*
        Método getCursos()
        Descripción: Devuelve un array con todos los cursos disponibles.
        Con este array tengo que generar el select dinámico del campo curso.
        Cuando estemos trabajando con base de datos: SELECT id, curso FROM cursos order by id.
    */
    public static function getCursos(): ?array
    {
        $cursos = [
            '1SMR',
            '2SMR',
            '1DAW',
            '2DAW',
            '1AD',
            '2AD'
        ];

        return $cursos;
    }

    /*
        Método getAsignaturas()
        Descripción: Devuelve un array con todas las asignaturas disponibles.
        Con este array tengo que generar una lista de checkbox dinámico del campo asignaturas.
        Cuando estemos trabajando con base de datos: SELECT id, asignatura FROM asignaturas order by id.
    */
    public static function getAsignaturas(): ?array
    {
        $asignaturas = [
            'DWES',
            'DWEC',
            'Despliegue de Aplicaciones',
            'HLC',
            'EINEM',
            'Diseño de Interfaces'
        ];

        return $asignaturas;
    }

    /*
        Método addAlumnos()
        Descripción: Método estático que devuelve un array con los alumnos de prueba disponibles.
    */
    public static function addAlumnos(): array
    {
        $alumnos = [];

        // Crear objetos de la clase Alumno y añadirlos al array
        $alumnos[] = new Alumno(
            1,
            'Laura',
            'García López',
            'laura.garcia@ejemplo.com',
            '2004-05-14',
            3,
            [0, 1, 2, 5]
        );

        $alumnos[] = new Alumno(
            2,
            'Carlos',
            'Martínez Ruiz',
            'carlos.martinez@ejemplo.com',
            '2003-11-28',
            2,
            [0, 1, 3]
        );

        $alumnos[] = new Alumno(
            3,
            'Sofía',
            'Sánchez Pérez',
            'sofia.sanchez@ejemplo.com',
            '2005-02-09',
            3,
            [0, 2, 4, 5]
        );

        $alumnos[] = new Alumno(
            4,
            'Javier',
            'Fernández Gómez',
            'javier.fernandez@ejemplo.com',
            '2002-08-21',
            1,
            [3, 4]
        );

        $alumnos[] = new Alumno(
            5,
            'Elena',
            'Romero Díaz',
            'elena.romero@ejemplo.com',
            '2004-12-03',
            3,
            [0, 1, 2, 3, 4]
        );

        return $alumnos;
    }

    /*
        Método indices_asignaturas_a_nombres()
        Descripción: Devuelve un array con los nombres de las asignaturas a partir de sus índices.
    */
    public function indices_asignaturas_a_nombres(array $indices): array
    {
        $asignaturas = self::getAsignaturas();$nombres = [];

        foreach ($indices as$indice) {
            if (isset($asignaturas[$indice])) {$nombres[] = $asignaturas[$indice];
            }
        }

        return $nombres;
    }

    /*
        Método: create()
        Descripción: Añade un objeto de la clase Alumno al final del array de alumnos.
    */
    public function create(Alumno $alumno): void
    {
        $this->talumnos[] =$alumno;
    }

    /*
        Método: read()
        Descripción: Devuelve un objeto de la clase Alumno a partir de su índice en el array.
    */
    public function read(int $indice): ?Alumno
    {
        return $this->talumnos[$indice] ?? null;
    }

    /*
        Método: getIndiceById()
        Descripción: Devuelve el índice del array de alumnos a partir de su id.
    */
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->talumnos as $indice =>$alumno) {
            if ($alumno->id ===$id) {
                return $indice;
            }
        }
        return null;
    }

    /*
        Método: update()
        Descripción: Actualiza un objeto de la clase Alumno a partir de su índice.
    */
    public function update(int $indice, Alumno$alumno_actualizado): void
    {
        if (isset($this->talumnos[$indice])) {$this->talumnos[$indice] =$alumno_actualizado;
        }
    }

    /*
        Método: delete()
        Descripción: Elimina un objeto de la clase Alumno a partir de su índice y reindexa el array.
    */
    public function delete(int $indice): void
    {
        if (isset($this->talumnos[$indice])) {
            unset($this->talumnos[$indice]);

            // Reindexar el array para mantener los índices consecutivos
            $this->talumnos = array_values($this->talumnos);
        }
    }
}