<?php

declare(strict_types=1);

class ProductoModel
{
    private mysqli $conexion;

    /**
     * Constructor: recibe la conexión mediante inyección de dependencias.
     */
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerProductos(): mysqli_result
    {
        try {

            $sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id
            ';

            return $this->conexion->query($sql);

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerCategorias(): array
    {
        try {

            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            // Ejecuto script sql
            // No es necesario preparar la consulta ya que no hay parámetros de entrada

            // Devuelve un objeto de la clase mysqli_result
            $resultado = $this->conexion->query($sql);

            // Devuelve un array asociativo con las categorias
            return $resultado->fetch_all(MYSQLI_ASSOC);
            
        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: createProducto
        Descripción: Añade nuevo producto a la tabla productos
        Parámetros:
            - $producto: objeto de la clase Producto
    */
    public function createProducto(Producto $producto): bool
    {
        try {
            $prepare_sql = '
                INSERT INTO productos (
                    id,
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    categoria_id
                ) VALUES (null, ?, ?, ?, ?, ?)
            ';

            // Obtengo objeto clase mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincular parámetros con el objeto $producto
            $stmt->bind_param(
                'ssdii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id
            );

            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: readProducto($id)
        Descripción: Obtiene en un objeto de la clase Producto todos los detalles del
        producto seleccionado
        Parámetros:
            - $id - id del producto
        Devuelve:
            - Objeto de la clase Producto o null si no existe
    */
    public function readProducto(int $id): ?Producto
    {
        try {
            $prepare_sql = '
                SELECT id, nombre, descripcion, precio, stock, categoria_id
                FROM productos WHERE id = ? LIMIT 1
            ';

            // Obtengo objeto clase mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincular parámetros
            $stmt->bind_param('i', $id);

            $stmt->execute();

            $producto = $stmt->get_result()->fetch_object('Producto');
            $stmt->close();

            return $producto ?: null;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener los detalles del producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateProducto($producto, $id)
        Descripción: actualiza los detalles de un producto
        Parámetros:
            - $producto (objeto de la clase Producto)
            - $id - id del producto
    */
    public function updateProducto(Producto $producto, int $id): bool
    {
        try {
            $prepare_sql = '
                UPDATE productos SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?,
                    categoria_id = ?
                WHERE id = ?
            ';

            // Obtengo objeto clase mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincular parámetros con el objeto $producto
            $stmt->bind_param(
                'ssdiii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id,
                $id
            );

            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: deleteProducto($id)
        Descripción: elimina un producto de la tabla productos por su id
        Parámetros:
            - $id - id del producto
        Devuelve:
            - bool (true si se eliminó el producto, false si no existía)
    */
    public function deleteProducto(int $id): bool
    {
        try {
            $prepare_sql = 'DELETE FROM productos WHERE id = ? LIMIT 1';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bind_param('i', $id);
            $resultado = $stmt->execute();
            $filasAfectadas = $stmt->affected_rows;
            $stmt->close();

            return $resultado && $filasAfectadas > 0;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al eliminar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: orderProductos($criterio)
        Descripción: devuelve todos los productos ordenados de forma ascendente según el número de columna
        Parámetros:
            - $criterio - número de columna (1: id, 2: nombre, 3: descripcion, 4: categoria, 5: stock, 6: precio)
        Devuelve:
            - Objeto mysqli_result
    */
    public function orderProductos(int $criterio): mysqli_result
    {
        try {
            $columnas = [
                1 => 'productos.id',
                2 => 'productos.nombre',
                3 => 'productos.descripcion',
                4 => 'categoria',
                5 => 'productos.stock',
                6 => 'productos.precio',
            ];

            if (!array_key_exists($criterio, $columnas)) {
                throw new Exception('Criterio de ordenación no válido.');
            }

            $columna = $columnas[$criterio];

            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY $columna ASC
            ";

            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: filterProductos($expresion)
        Descripción: filtra los productos que contengan la expresión en cualquiera de sus campos
        Parámetros:
            - $expresion - cadena de búsqueda
        Devuelve:
            - Objeto mysqli_result
    */
    public function filterProductos(string $expresion): mysqli_result
    {
        try {
            $prepare_sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE CONCAT_WS(
                    ' ',
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre,
                    productos.stock,
                    productos.precio
                ) LIKE ?
                ORDER BY productos.id ASC
            ";

            $stmt = $this->conexion->prepare($prepare_sql);
            $likeExpresion = '%' . $expresion . '%';
            $stmt->bind_param('s', $likeExpresion);
            $stmt->execute();

            $resultado = $stmt->get_result();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}