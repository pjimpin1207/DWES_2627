<?php

    class Producto Extends Controller {

        function __construct() {

            parent ::__construct(); 
            
            
        }

        function render() {

            $this->view->render('Producto/index');
        }

        /*
            Método:  delelte
            Descripción: Elimina un Producto
            Parámetros:  $id: Identificador del Producto a eliminar
        */
        function delete($param = []) {

            $id = $param[0];

            echo "Eliminar Producto con id: " . $id;

            exit();
        }

         /*
            Método:  show
            Descripción: Muestra los detalles de un Producto
            Parámetros:  $id: Identificador del Producto a eliminar
        */
        function show($param = []) {

            $id = $param[0];

            echo "Muestra Producto con id: " . $id;

            exit();
        }

        /*
            Método:  edit
            Descripción: Edita los detalles de un Producto
            Parámetros:  $id: Identificador del Producto a editar
        */
        function edit($param = []) {

            $id = $param[0];

            echo "Edita Producto con id: " . $id;

            exit();
        }
    }

?>