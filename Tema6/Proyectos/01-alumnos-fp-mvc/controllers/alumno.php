<?php

class Alumno extends Controller
{
    /** GET /alumno */
    public function render(): void
    {
        $this->view->titulo  = 'Tabla de Alumnos - FP MVC';
        $this->view->alumnos = $this->model->getAlumnos();
        $this->view->render('alumno/main/index');
    }

    /** GET /alumno/new */
    public function new(): void
    {
        $this->view->titulo = 'Nuevo Alumno';
        // Obtener los datos necesarios para el formulario: cursos
        $this->view->cursos = $this->model->getCursos();
        $this->view->render('alumno/new/index');
    }

    /** POST /alumno/create */
    public function create(): void
    {
        $this->requireMethod('POST');

        // Procesar los datos del formulario y crear un nuevo alumno
        $nombre = $_POST['nombre'] ?? '';
        $apellidos = $_POST['apellidos'] ?? '';
        $email = $_POST['email'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        $nacionalidad = $_POST['nacionalidad'] ?? null;
        $dni = $_POST['dni'] ?? null;
        $fecha_nac = $_POST['fecha_nac'] ?? null;
        $curso_id = isset($_POST['curso_id']) ? (int)$_POST['curso_id'] : null;

        // Aquí puedes agregar validaciones adicionales según tus necesidades

        // Crear una instancia de AlumnoEntity con los datos recibidos
        $alumno = new AlumnoEntity(
            $nombre,
            $apellidos,
            $email,
            $telefono,
            $nacionalidad,
            $dni,
            $fecha_nac,
            $curso_id
        );

        // Insertar el nuevo alumno en la base de datos
        if ($this->model->insertar($alumno)) {
            flash('success', 'Alumno creado correctamente.');
            redirect('alumno');
        } else {
            flash('danger', 'Error al crear el alumno.');
            redirect('alumno/new');
        }
    }

    /** GET /alumno/edit/{id} */
    public function edit(int $id): void
    {
        // TODO (alumnos): obtener el alumno por su $id con un nuevo método del modelo (getAlumno)
        // TODO: obtener también la lista de cursos (getCursos) para el select del formulario
        // TODO: asignar los datos a $this->view y mostrar la vista 'alumno/edit/index'
        // TODO: si el alumno no existe, lanzar una HttpException con código 404
    }

    /** POST /alumno/update/{id} */
    public function update(int $id): void
    {
        // TODO (alumnos): comprobar que la petición es POST (requireMethod)
        // TODO: recoger y validar los datos de $_POST (como en create())
        // TODO: crear un AlumnoEntity con los datos y llamar a un nuevo método del modelo (update)
        // TODO: informar con flash() del resultado y redirigir con redirect()
    }

    /** GET /alumno/show/{id} */
    public function show(int $id): void
    {
        // TODO (alumnos): obtener el alumno por su $id desde el modelo
        // TODO: asignar los datos a $this->view y mostrar la vista 'alumno/show/index'
        // TODO: si el alumno no existe, lanzar una HttpException con código 404
    }

    /** POST /alumno/delete/{id} - las operaciones que modifican datos nunca por GET */
    public function delete(int $id): void
    {
        // TODO (alumnos): comprobar que la petición es POST (requireMethod)
        // TODO: llamar a un nuevo método del modelo (delete) que elimine el alumno con una consulta preparada
        // TODO: informar con flash() del resultado y redirigir al listado
    }

    /** GET /alumno/order/{campo} */
    public function order(string $campo): void
    {
        // TODO (alumnos): validar $campo contra una lista blanca de columnas permitidas
        //                 (nunca concatenar directamente en el SQL datos que vienen de la URL)
        // TODO: pedir al modelo los alumnos ordenados por ese campo (ORDER BY)
        // TODO: reutilizar la vista del listado 'alumno/main/index'
    }

    /** GET /alumno/search/{prompt} */
    public function search(string $prompt): void
    {
        // TODO (alumnos): pedir al modelo los alumnos que coincidan con $prompt (WHERE ... LIKE :prompt)
        // TODO: usar consulta preparada con bindValue y los comodines % en el valor, no en el SQL
        // TODO: reutilizar la vista del listado 'alumno/main/index'
    }

}