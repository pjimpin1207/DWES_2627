<?php

class TablaLibros
{
    public array $Tlibros;

    public function __construct()
    {
        $this->Tlibros = [];
    }

    // funcion para crear libro
    public function create(Libro $libro): void
    {
        $this->Tlibros[] =$libro;
    }

    //devuelve el libro de la posición indicada en el array de libros.
    public function read(int $indice): ?Libro
    {
        return $this->Tlibros[$indice] ?? null;
    }

    // recibe un objeto de tipo 'Libro' y la posición en el array de libros, y actualiza el libro en esa posición.
    public function update(Libro $libro, int$indice): void
    {
        if (isset($this->Tlibros[$indice])) {$this->Tlibros[$indice] =$libro;
        }
    }

    // funcion para eliminar un libro
    public function delete(int $indice): void
    {
        if (isset($this->Tlibros[$indice])) {
            unset($this->Tlibros[$indice]);
            $this->Tlibros = array_values($this->Tlibros);
        }
    }

    // actualiza el array de libros con la menos 5 libros de ejemplo, con datos ficticios.
    public function addLibros(): void
    {
        $this->Tlibros = [
            new Libro(1, 'El Quijote', '1754-01-23', 'Cervantes', 0, [1], 863, 15, 19.95),
            new Libro(2, 'Libro2', '1965-08-01', 'Francisco', 1, [0, 1], 704, 8, 22.50),
            new Libro(3, 'Libro3', '1954-07-30', 'Pepe', 2, [0, 1], 1216, 12, 29.90),
            new Libro(4, 'Libro4', '2022-08-01', 'Roberto', 3, [0, 2], 464, 20, 39.95),
            new Libro(5, 'Libro5', '2026-01-01', 'Pepe', 3, [0, 2], 496, 10, 18.90)
        ];
    }

    // devuelve un array con las categorías predefinidas. Ha de ser de tipo estático.
    public static function getCategorias(): array
    {
        return [
            0 => 'Novela',
            1 => 'Ciencia Ficción',
            2 => 'Fantasía',
            3 => 'Historia',
        ];
    }

    // devuelve un array con las etiquetas predefinidas. Ha de ser de tipo estático.
    public static function getEtiquetas(): array
    {
        return [
            0 => 'Bestseller',
            1 => 'Clásico',
            2 => 'Novedad',
        ];
    }

    // recibe un id y devuelve el índice del libro en el array de libros, si no lo encuentra devuelve null.
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->Tlibros as $indice =>$libro) {
            if ($libro->id ===$id) {
                return $indice;
            }
        }
        return null;
    }

    // recibe un array de índices de etiquetas y devuelve un array con los nombres de las etiquetas correspondientes.
    public function indice_etiquetas_a_nombres(array $indices): array
    {
        $etiquetas = self::getEtiquetas();$nombres = [];

        foreach ($indices as$indice) {
            if (isset($etiquetas[$indice])) {$nombres[] = $etiquetas[$indice];
            }
        }

        return $nombres;
    }
}