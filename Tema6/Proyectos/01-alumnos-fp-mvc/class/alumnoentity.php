<?php

/**
 * Entidad Alumno: representa un registro de la tabla alumnos.
 * No lleva id: lo genera el servidor de base de datos (AUTO_INCREMENT).
 * Se llama AlumnoEntity porque Alumno ya es el nombre del controlador.
 */
class AlumnoEntity
{
    public string $nombre;
    public string $apellidos;
    public ?string $email;
    public ?string $telefono;
    public ?string $nacionalidad;
    public ?string $dni;
    public ?string $fecha_nac;
    public ?int $curso_id;

    public function __construct(
        string $nombre = '',
        string $apellidos = '',
        ?string $email = null,
        ?string $telefono = null,
        ?string $nacionalidad = null,
        ?string $dni = null,
        ?string $fecha_nac = null,
        ?int $curso_id = null
    ) {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->nacionalidad = $nacionalidad;
        $this->dni = $dni;
        $this->fecha_nac = $fecha_nac;
        $this->curso_id = $curso_id;
    }
    
}