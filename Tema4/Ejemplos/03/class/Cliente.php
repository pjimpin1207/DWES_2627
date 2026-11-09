<?php


/* 
    Clase Cliente
    
    Atributos:
        - Nombre
        - Poblacion
        - DNI

    Metodos:
        
        
*/

Class Cliente {
    private ?String $nombre;
    private ?String $poblacion;
    private ?String $dni;

    public function __construct(
        ?String $nombre = null,
        ?String $poblacion = null,
        ?String $dni = null
    )
    {
        $this->nombre = $nombre;
        $this->poblacion = $poblacion;
        $this->dni = $dni;
    }

    // Getters y Setters

    //Getters
    public function getNombre():string {
        return $this->nombre;
    }

    public function getPoblacion():string {
        return $this->poblacion;
    }

    public function getDni():string {
        return $this->dni;
    }

    //Setters
    public function setNombre(string $nombre):void{
        $this->nombre = $nombre;
    }

    public function SetPoblacion(string $poblacion):void {
        $this->poblacion = $poblacion;
    }

    public function setDni(string $dni):void {
        $this->dni= $dni;
    }
}