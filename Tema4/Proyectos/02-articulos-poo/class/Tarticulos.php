<?php

/*
    Archivo: Tarticulos.php
    Descripción: Clase Tarticulos, gestiona un array de objetos de la clase Articulo.
    Características: POO sin encapsulamiento (Proyecto 4.2).
    Atributos:
        - public ?array $tarticulos
    Métodos:
        - __construct()
        - getMarcas()
        - getCategorias()
        - addArticulos()
        - get_indice_categorias_a_nombres()
        - create()
        - getArticuloById()
        - getIndiceById()
        - update()
        - delete()
*/

class Tarticulos
{
    public ?array $tarticulos;

    public function __construct()
    {
        $this->tarticulos = [];
    }

    /*
        Método getMarcas()
        Descripción: Devuelve un array con todas las marcas de artículos disponibles.
    */
    public static function getMarcas(): ?array
    {
        return [
            'Samsung',
            'LG',
            'Sony',
            'Apple',
            'Xiaomi',
            'Huawei',
            'Motorola',
            'Nokia',
            'Oppo'
        ];
    }

    /*
        Método getCategorias()
        Descripción: Devuelve un array con todos los tipos de categorías disponibles.
    */
    public static function getCategorias(): ?array
    {
        return [
            'Electrónica',
            'Tablet',
            'Laptop',
            'Smartwatch',
            'Television',
            'Audio',
            'Cámara',
            'Accesorios'
        ];
    }

    /*
        Método addArticulos()
        Descripción: Crea artículos de prueba y los añade al array $tarticulos.
    */
    public function addArticulos(): void
    {
        $this->tarticulos[] = new Articulo(
            1,
            'Smartphone Samsung Galaxy S21',
            'S21',
            '0',
            [0, 2, 3],
            5,
            12.45
        );

        $this->tarticulos[] = new Articulo(
            2,
            'Tablet Samsung Galaxy Tab S7',
            'Tab S7',
            '0',
            [0, 1, 3],
            10,
            15.99
        );

        $this->tarticulos[] = new Articulo(
            3,
            'Laptop LG Gram 17',
            'Gram 17',
            '1',
            [0, 2, 4],
            3,
            25.99
        );

        $this->tarticulos[] = new Articulo(
            4,
            'Smartwatch Sony Smartwatch 3',
            'Smartwatch 3',
            '2',
            [0, 3, 5],
            7,
            9.99
        );

        $this->tarticulos[] = new Articulo(
            5,
            'Television Apple TV 4K',
            'TV 4K',
            '3',
            [0, 4, 6],
            2,
            19.99
        );

        $this->tarticulos[] = new Articulo(
            6,
            'Audio Xiaomi Mi Soundbar',
            'Mi Soundbar',
            '4',
            [0, 5, 7],
            8,
            14.99
        );
    }

    /*
        Método get_indice_categorias_a_nombres()
        Descripción: Devuelve un array con los nombres de las categorías a partir de sus índices.
    */
    public function get_indice_categorias_a_nombres(array $indices): array
    {
        $categorias = self::getCategorias();
        $nombres = [];

        foreach ($indices as $indice) {
            if (isset($categorias[$indice])) {
                $nombres[] = $categorias[$indice];
            }
        }

        return $nombres;
    }

    /*
        Método create()
        Descripción: Añade un objeto Articulo al final del array.
    */
    public function create(Articulo $articulo): void
    {
        $this->tarticulos[] = $articulo;
    }

    /*
        Método getArticuloById()
        Descripción: Devuelve un objeto Articulo a partir de su id, o null si no existe.
    */
    public function getArticuloById(int $id): ?Articulo
    {
        foreach ($this->tarticulos as $articulo) {
            if ($articulo->id === $id) {
                return $articulo;
            }
        }
        return null;
    }

    /*
        Método getIndiceById()
        Descripción: Devuelve el índice del array de artículos a partir de su id, o null.
    */
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->tarticulos as $indice => $articulo) {
            if ($articulo->id === $id) {
                return $indice;
            }
        }
        return null;
    }

    /*
        Método update()
        Descripción: Actualiza un objeto Articulo a partir de su índice.
    */
    public function update(int $indice, Articulo $articulo_actualizado): void
    {
        if (isset($this->tarticulos[$indice])) {
            $this->tarticulos[$indice] = $articulo_actualizado;
        }
    }

    /*
        Método delete()
        Descripción: Elimina un objeto Articulo a partir de su índice y reindexa el array.
    */
    public function delete(int $indice): void
    {
        if (isset($this->tarticulos[$indice])) {
            unset($this->tarticulos[$indice]);
            $this->tarticulos = array_values($this->tarticulos);
        }
    }
}