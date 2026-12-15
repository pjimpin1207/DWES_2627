<?php

// Activa el tipado estricto
declare(strict_types=1);

/*
    Clase: ProductoModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla productos
*/
class ProductoModel
{
    // Manejador de la conexión a la base de datos
    private PDO $conexion;

    /*
        Método: __construct()
        Descripción: Inicializa el modelo inyectando la conexión activa a la base de datos
        Parámetros:
            - $conexion (PDO): Objeto de conexión PDO activo
        Devuelve: void
    */
    public function __construct(PDO $conexion)
    {
        // Almacena la conexión recibida en la propiedad privada
        $this->conexion = $conexion;
    }

    /*
        Método: obtenerProductos()
        Descripción: Consulta todos los productos junto con el nombre de su categoría ordenados por ID
        Parámetros: Ninguno
        Devuelve: PDOStatement - Sentencia ya ejecutada; se recorre con foreach o fetch()
                  (cada fila llega como objeto stdClass por FETCH_OBJ)
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
        Nota: query() se usa porque la SQL no contiene datos del usuario; si los
              tuviera habría que usar prepare() + execute() para evitar inyección SQL.
    */
    public function obtenerProductos(): PDOStatement
    {
        try {

            // Consulta SQL para obtener todos los productos con su categoría asociada, así como las etiquetas asociadas a cada producto, ordenados por ID
            $sql = "
               SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM productos_etiquetas
                        INNER JOIN etiquetas
                            ON productos_etiquetas.etiqueta_id = etiquetas.id
                        WHERE productos_etiquetas.producto_id = productos.id
                    ) AS etiquetas
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id ASC
            ";

            // Cambia el modo de fetch por defecto a objetos anónimos (stdClass).
            // Debe hacerse ANTES de query(): el PDOStatement hereda el modo en el momento de crearse
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            // Ejecuta la consulta directa y devuelve el objeto PDOStatement
            return $this->conexion->query($sql);

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias()
        Descripción: Obtiene todas las categorías ordenadas alfabéticamente para poblar listas desplegables
        Parámetros: Ninguno
        Devuelve: array - Array asociativo con el id y nombre (categoria) de cada categoría
    */
    public function obtenerCategorias(): array
    {
        try {

            // Consulta SQL para obtener todas las categorías ordenadas por nombre
            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            
            // Establecer tipo fectch para obtener un array asociativo con id => categoria
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            // Ejecuta la consulta directa al no requerir parámetros de entrada
            $resultado = $this->conexion->query($sql);
            

            // Con FETCH_KEY_PAIR, fetchAll() devuelve [id => categoria, ...]
            return $resultado->fetchAll();

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta de categorías
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    
    /*
        Método: obtenerEtiquetas()
        Descripción: Obtiene todas las etiquetas ordenadas alfabéticamente para poblar listas de checkboxes
        Parámetros: Ninguno
        Devuelve: array - Array asociativo con el id y nombre (etiqueta) de cada etiqueta
    */
    public function obtenerEtiquetas(): array
    {
        try {

            // Consulta SQL para obtener todas las etiquetas ordenadas por nombre
            $sql = "SELECT id, nombre as etiqueta FROM etiquetas ORDER BY nombre ASC";

            // Modo de fetch KEY_PAIR (id => etiqueta); se fija antes de query() para que el
            // PDOStatement lo herede (si se fija después, no afecta a la sentencia ya creada)
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            // Ejecuta la consulta directa al no requerir parámetros de entrada
            $resultado = $this->conexion->query($sql);

            // Devuelve [id => etiqueta, ...]
            return $resultado->fetchAll();

        } catch (PDOException $e) {

            // Relanza una excepción descriptiva si falla la consulta de etiquetas
            throw new Exception(
                'Error al obtener las etiquetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: createProducto()
        Descripción: Inserta un producto y sus etiquetas (tabla intermedia productos_etiquetas)
                     dentro de UNA ÚNICA TRANSACCIÓN.
        Parámetros:
            - $producto (Producto): Objeto con los datos del nuevo producto a insertar
            - $etiquetas (array): IDs de las etiquetas asignadas (puede estar vacío)
        Devuelve: bool - true si todo se confirmó (commit)
        Lanza: RuntimeException - Si algo falla, tras deshacer los cambios (rollBack)

        Por qué una transacción:
            Añadir un producto implica DOS tipos de INSERT dependientes:
              1) una fila en productos
              2) N filas en productos_etiquetas (una por etiqueta), que necesitan el id
                 autogenerado en (1).
            Si fallara el paso 2 (p. ej. etiqueta inexistente -> error de clave foránea)
            sin transacción quedaría un producto sin sus etiquetas (datos inconsistentes).
            Con transacción es "todo o nada" (atomicidad).

        Flujo:
            beginTransaction() -> INSERT producto -> lastInsertId() -> INSERT etiquetas
            (bucle) -> commit()      |   ante PDOException -> rollBack()
    */
    public function createProducto(Producto $producto, array $etiquetas):bool
    {

        try {

            // Desactiva el autocommit: los cambios no son definitivos hasta llamar a commit()
            $this->conexion->beginTransaction();

            // Plantilla SQL parametrizada para insertar un nuevo producto
            $prepare_sql = '
            INSERT INTO productos (
                nombre,
                descripcion,
                precio,
                stock,
                categoria_id
            ) VALUES ( 
                :nombre, 
                :descripcion, 
                :precio, 
                :stock, 
                :categoria_id
            )
        ';
        
        // Prepara la sentencia SQL y obtiene el objeto PDOStatement
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincula con bindValue() el VALOR actual de cada dato al marcador con nombre (:nombre...).
        // El tercer argumento indica el tipo PDO. El precio se envía como PARAM_STR porque PDO
        // no tiene tipo decimal y así se evitan errores de redondeo de float en columnas DECIMAL.
        $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
        $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
        $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);

        // Ejecuta la sentencia preparada
        $stmt->execute();

        // Obtiene el ID autogenerado del producto recién insertado (necesario para la tabla intermedia).
        // Es válido dentro de la transacción aunque todavía no se haya hecho commit.
        $producto_id = (int) $this->conexion->lastInsertId();

        // Inserta las etiquetas asociadas al producto en la tabla intermedia productos_etiquetas
        $insert_etiqueta_sql = '
            INSERT INTO productos_etiquetas (producto_id, etiqueta_id)
            VALUES (:producto_id, :etiqueta_id)
        ';
        $stmt_etiqueta = $this->conexion->prepare($insert_etiqueta_sql);
        
        // Aquí se usa bindParam() (vincula por REFERENCIA a la variable, no a su valor):
        // la sentencia se prepara una vez y se ejecuta varias veces cambiando solo la variable
        $stmt_etiqueta->bindParam(':producto_id', $producto_id, PDO::PARAM_INT);
        $etiqueta_id_param = 0;
        $stmt_etiqueta->bindParam(':etiqueta_id', $etiqueta_id_param, PDO::PARAM_INT);

        // Una ejecución (una fila en productos_etiquetas) por cada etiqueta seleccionada
        foreach ($etiquetas as $etiqueta_id) {
            $etiqueta_id_param = (int) $etiqueta_id;
            $stmt_etiqueta->execute();
        }

        // Confirma la transacción: producto y etiquetas se hacen permanentes a la vez
        $this->conexion->commit();

        return true;

        } catch (PDOException $e) {
            // PDOException la lanza PDO (ERRMODE_EXCEPTION) ante cualquier fallo SQL.
            // Revierte la transacción: se descarta el producto y las etiquetas ya insertadas.
            // Se comprueba inTransaction() porque rollBack() sin transacción activa lanza otra excepción
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            
            // Relanza una excepción descriptiva si falla la inserción
            throw new RuntimeException(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: buildSelectProductosQuery()
        Descripción: Devuelve la consulta base SELECT de productos con su categoría y etiquetas agrupadas
        Parámetros: Ninguno
        Devuelve: string - Consulta SQL base sin cláusulas WHERE ni ORDER BY
    */
    private function buildSelectProductosQuery(): string
    {
        return "
            SELECT
                productos.id,
                productos.nombre,
                productos.descripcion,
                categorias.nombre AS categoria,
                (
                    SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                    FROM productos_etiquetas
                    INNER JOIN etiquetas
                        ON productos_etiquetas.etiqueta_id = etiquetas.id
                    WHERE productos_etiquetas.producto_id = productos.id
                ) AS etiquetas,
                productos.stock,
                productos.precio
            FROM productos
            INNER JOIN categorias
                ON productos.categoria_id = categorias.id
        ";
    }

    /*
        Método: insertarEtiquetasProducto()
        Descripción: Inserta las relaciones producto-etiqueta en la tabla intermedia productos_etiquetas
        Parámetros:
            - $producto_id (int): ID del producto
            - $etiquetas (array): Lista de IDs de etiquetas a asociar
        Devuelve: void
    */
    private function insertarEtiquetasProducto(int $producto_id, array $etiquetas): void
    {
        $insert_etiqueta_sql = '
            INSERT INTO productos_etiquetas (producto_id, etiqueta_id)
            VALUES (:producto_id, :etiqueta_id)
        ';
        $stmt_etiqueta = $this->conexion->prepare($insert_etiqueta_sql);

        $stmt_etiqueta->bindParam(':producto_id', $producto_id, PDO::PARAM_INT);
        $etiqueta_id_param = 0;
        $stmt_etiqueta->bindParam(':etiqueta_id', $etiqueta_id_param, PDO::PARAM_INT);

        foreach (array_unique($etiquetas) as $etiqueta_id) {
            $etiqueta_id_param = (int) $etiqueta_id;
            $stmt_etiqueta->execute();
        }
    }

    /*
        Método: readProducto()
        Descripción: Obtiene un producto por su ID hidratado como instancia de la clase Producto
        Parámetros:
            - $id (int): Identificador único del producto
        Devuelve: ?Producto - Objeto Producto si existe o null si no se encuentra
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
    */
    public function readProducto(int $id): ?Producto
    {
        try {
            $sql = '
                SELECT id, nombre, descripcion, precio, stock, categoria_id
                FROM productos
                WHERE id = :id
                LIMIT 1
            ';

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt->setFetchMode(PDO::FETCH_CLASS, 'Producto');
            $producto = $stmt->fetch();

            return $producto ?: null;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al leer el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerEtiquetasProducto()
        Descripción: Obtiene los IDs de todas las etiquetas asociadas a un producto
        Parámetros:
            - $id (int): Identificador del producto
        Devuelve: array - Lista de IDs de etiquetas asociadas al producto
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
    */
    public function obtenerEtiquetasProducto(int $id): array
    {
        try {
            $sql = '
                SELECT etiqueta_id
                FROM productos_etiquetas
                WHERE producto_id = :id
                ORDER BY etiqueta_id ASC
            ';

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las etiquetas del producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateProducto()
        Descripción: Actualiza un producto y sincroniza sus etiquetas dentro de una única transacción
        Parámetros:
            - $producto (Producto): Objeto con los nuevos datos del producto
            - $id (int): Identificador del producto a actualizar
            - $etiquetas (array): IDs de las nuevas etiquetas seleccionadas
        Devuelve: bool - true si la transacción se confirmó correctamente
        Lanza: RuntimeException - Si falla alguna operación, tras ejecutar rollBack()
    */
    public function updateProducto(Producto $producto, int $id, array $etiquetas): bool
    {
        try {
            $this->conexion->beginTransaction();

            $sql = '
                UPDATE productos
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock,
                    categoria_id = :categoria_id,
                    update_up = CURRENT_TIMESTAMP
                WHERE id = :id
            ';

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
            $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
            $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $delete_sql = '
                DELETE FROM productos_etiquetas
                WHERE producto_id = :id
            ';
            $stmt_delete = $this->conexion->prepare($delete_sql);
            $stmt_delete->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt_delete->execute();

            $this->insertarEtiquetasProducto($id, $etiquetas);

            $this->conexion->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: showProducto()
        Descripción: Obtiene el detalle completo de un producto (categoría y etiquetas) para solo lectura
        Parámetros:
            - $id (int): Identificador único del producto
        Devuelve: ?stdClass - Objeto stdClass con los datos del producto o null si no existe
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
    */
    public function showProducto(int $id): ?stdClass
    {
        try {
            $sql = $this->buildSelectProductosQuery() . '
                WHERE productos.id = :id
                LIMIT 1
            ';

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            $producto = $stmt->fetch();

            return $producto ?: null;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al mostrar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: deleteProducto()
        Descripción: Elimina un producto por su ID (sus etiquetas se borran en cascada por ON DELETE CASCADE)
        Parámetros:
            - $id (int): Identificador único del producto a eliminar
        Devuelve: bool - true si se eliminó el producto, false si no existía
        Lanza: RuntimeException - Si falla la eliminación (p. ej. restricción ON DELETE RESTRICT en linea_pedido)
    */
    public function deleteProducto(int $id): bool
    {
        try {
            $sql = '
                DELETE FROM productos
                WHERE id = :id
                LIMIT 1
            ';

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            $mensaje = (string) $e->getCode() === '23000'
                ? 'No se puede eliminar el producto porque está asociado a un pedido existente.'
                : 'Error al eliminar el producto: ' . $e->getMessage();

            throw new RuntimeException(
                $mensaje,
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: orderProductos()
        Descripción: Obtiene todos los productos ordenados ascendentemente según el número de columna indicado
        Parámetros:
            - $criterio (int): Número de columna (1 id, 2 nombre, 3 descripción, 4 categoría, 5 etiquetas, 6 stock, 7 precio)
        Devuelve: PDOStatement - Sentencia ejecutada con resultados en modo FETCH_OBJ
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
    */
    public function orderProductos(int $criterio): PDOStatement
    {
        try {
            if ($criterio < 1 || $criterio > 7) {
                $criterio = 1;
            }

            $sql = $this->buildSelectProductosQuery() . "
                ORDER BY $criterio ASC
            ";

            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->conexion->query($sql);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: filterProductos()
        Descripción: Filtra los productos cuya información (incluida categoría y etiquetas) contenga la expresión indicada
        Parámetros:
            - $expresion (string): Texto a buscar en cualquiera de las columnas del listado
        Devuelve: PDOStatement - Sentencia ejecutada con resultados en modo FETCH_OBJ
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
    */
    public function filterProductos(string $expresion): PDOStatement
    {
        try {
            $sql = "
                SELECT * FROM (
                    " . $this->buildSelectProductosQuery() . "
                ) AS listado
                WHERE CONCAT_WS(' ', id, nombre, descripcion, categoria, etiquetas, stock, precio) LIKE :expresion
                ORDER BY id ASC
            ";

            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            $stmt = $this->conexion->prepare($sql);
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $stmt->bindValue(':expresion', '%' . $expresion . '%', PDO::PARAM_STR);
            $stmt->execute();

            return $stmt;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

}
                                                            