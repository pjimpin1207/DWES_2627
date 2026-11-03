<?php


/* Ejemplo 4.1

    Crear la clase Persona con los atributos nombre, edad y sexo.
    Crear un metodo constructor que inicialice los atributos de la calse.
    Crear un metodo que muestre los datos de la persona.
    Crear un objeto de la clase Persona y mostrar sus datos

*/


Class Persona {
    // propiedades o atributos
    public ?string $nombre;
    public ?int $edad;
    public ?string $sexo;

    public function __construct(){
        $this ->  nombre = null;
        $this->edad = null;
        $this->sexo = null;
    }
}

    // Creamos un objeto a partir de la clase Persona
    $persona1 = new Persona();

    var_dump($persona1);
}