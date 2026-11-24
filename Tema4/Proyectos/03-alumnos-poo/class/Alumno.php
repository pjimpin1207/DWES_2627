<?php

/*
    fichero: Alumno.php
    @autor: Pablo Jiménez Pinto
    @fecha: 2026-11-23
    @proyecto: proyecto43
*/

/**
 * Clase Alumno
 *
 * @description Clase que representa un alumno con propiedades públicas y métodos para manejar su información. Sin encapsulamiento.
 * 
 * @atributos:
 *  - $id: Identificador único del alumno.
 *  - $nombre: Nombre del alumno.
 *  - $apellidos: Apellidos del alumno.
 *  - $email: Correo electrónico del alumno.
 *  - $f_nacimiento: Fecha de nacimiento en formato AAAA-MM-DD.
 *  - $curso: Índice del curso seleccionado de una lista.
 *  - $asignaturas: Array de índices de las asignaturas seleccionadas de una lista checkbox.
 * 
 * @métodos:
 *  - constructor: parámetros opcionales.
 *  - getEdad(): calcula la edad actual del alumno a partir de su fecha de nacimiento.
 */

class Alumno
{
    public ?int $id;
    public ?string $nombre;
    public ?string $apellidos;
    public ?string $email;
    public ?string $f_nacimiento;
    public ?int $curso;
    public ?array $asignaturas;

    // Método constructor sin encapsulamiento
    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $apellidos = null,
        ?string $email = null,
        ?string $f_nacimiento = null,
        ?int $curso = null,
        ?array $asignaturas = []
    ) {
        $this->id =$id;
        $this->nombre =$nombre;
        $this->apellidos =$apellidos;
        $this->email =$email;
        $this->f_nacimiento =$f_nacimiento;
        $this->curso =$curso;
        $this->asignaturas =$asignaturas;
    }

    // Método getEdad(): devuelve la edad actual en años cumplidos (valor calculado)
    public function getEdad(): int
    {
        $nacimiento = new DateTime($this->f_nacimiento);$hoy = new DateTime();
        return $nacimiento->diff($hoy)->y;
    }
}