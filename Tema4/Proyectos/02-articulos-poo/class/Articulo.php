<?php

/*
    fichero: Articulo.php
    @autor: Pablo Jiménez Pinto
    @fecha: 2026-11-23
    @proyecto: proyecto42
*/

/**
 * Clase Articulo
 *
 * @description Clase que representa un artículo con atributos públicos (POO sin encapsulamiento).
 * 
 * @atributos:
 *  - $id: Identificador único del artículo.
 *  - $descripcion: Descripción del artículo.
 *  - $modelo: Modelo del artículo.
 *  - $marca: Índice de la marca en el array de marcas.
 *  - $categorias: Array de índices de las categorías seleccionadas.
 *  - $unidades: Stock en almacén de este artículo.
 *  - $precio: Precio del artículo.
 * 
 * @métodos:
 *  - constructor: parámetros opcionales.
 */

class Articulo
{
    public ?int $id;
    public ?string $descripcion;
    public ?string $modelo;
    public ?string $marca;
    public ?array $categorias;
    public ?int $unidades;
    public ?float $precio;

    // Método constructor (sin encapsulamiento)
    public function __construct(
        ?int $id = null,
        ?string $descripcion = null,
        ?string $modelo = null,
        ?string $marca = null,
        ?array $categorias = [],
        ?int $unidades = null,
        ?float $precio = null
    ) {
        $this->id = $id;
        $this->descripcion = $descripcion;
        $this->modelo = $modelo;
        $this->marca = $marca;
        $this->categorias = $categorias;
        $this->unidades = $unidades;
        $this->precio = $precio;
    }
}