<?php

/**
 * Modelo de alumnos.
 * Para la demo trabaja con datos en memoria; para usar la base de datos
 * sustituir el cuerpo de cada método por consultas preparadas con $this->db().
 *
 *   $st = $this->db()->prepare('SELECT * FROM alumnos WHERE id = :id');
 *   $st->execute([':id' => $id]);
 *   return $st->fetch() ?: null;
 */
class alumnoModel extends Model
{
    /*
        Método: getAlumnos()
        Descripción: Devuelve un array con todos los alumnos.
   */
    public function getAlumnos()
    {
        try{

        $sql = "
                SELECT 
                    alumnos.id,
                    concat_ws(', ', alumnos.apellidos, alumnos.nombre) as alumno,
                    alumnos.email,
                    alumnos.nacionalidad,
                    alumnos.dni,
                    alumnos.fecha_nac,
                    timestampdiff(year, alumnos.fecha_nac, current_date) as edad,
                    cursos.nombreCorto as curso
                FROM alumnos
                    INNER JOIN cursos ON alumnos.curso_id = cursos.id
                ORDER BY alumnos.id;
        ";

         // Conectar con la base de datos
        $db = $this->db();

        // Preparar la consulta
        $stmt = $db->prepare($sql);

        // Ejecutar la consulta
        $stmt->execute();

        return $stmt;

        } catch (PDOException $e) {
            // Manejar el error de conexión o consulta
            throw new HttpException(
                DEBUG ? "Error al obtener los alumnos: " . $e->getMessage() : "Error al obtener los alumnos.", 
                500, 
                $e
            );
        }
        

       
    }

    /*
        Método: insertar()
        Descripción: Inserta un nuevo alumno usando una consulta preparada.
        Retorna true si se ha insertado correctamente.
    */
    public function insertar(AlumnoEntity $alumno): bool
    {
        try {
            $sql = "INSERT INTO alumnos (
                        nombre, 
                        apellidos, 
                        email, 
                        telefono, 
                        nacionalidad, 
                        dni, 
                        fecha_nac, 
                        curso_id
                    )
                    VALUES (
                        :nombre, 
                        :apellidos, 
                        :email, 
                        :telefono, 
                        :nacionalidad, 
                        :dni, 
                        :fecha_nac, 
                        :curso_id
                    )";
            // Preparar la consulta
            $stmt = $this->db()->prepare($sql);
            // vincular los parámetros con los valores del objeto AlumnoEntity
            $stmt->bindValue(':nombre', $alumno->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':apellidos', $alumno->apellidos, PDO::PARAM_STR);
            $stmt->bindValue(':email', $alumno->email, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $alumno->telefono, PDO::PARAM_STR);
            $stmt->bindValue(':nacionalidad', $alumno->nacionalidad, PDO::PARAM_STR);
            $stmt->bindValue(':dni', $alumno->dni, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_nac', $alumno->fecha_nac, PDO::PARAM_STR);
            $stmt->bindValue(':curso_id', $alumno->curso_id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new HttpException(
                DEBUG ? "Error al insertar el alumno: " . $e->getMessage() : "Error al insertar el alumno.",
                500,
                $e
            );
        }
    }

    // TODO (alumnos): añadir aquí los métodos que faltan para completar el CRUD:
    //   getAlumno($id), update(AlumnoEntity $alumno, $id), delete($id),
    //   getAlumnosOrdenados($campo) y buscar($prompt)
    //   Todos deben usar consultas preparadas y capturar PDOException como los métodos anteriores.

    /*
        Método: getCursos()
        Descripción: Devuelve un array con todos los cursos para generar un select dinámico en el formulario de alta de alumnos.
        Retorna un array asociativo donde la clave es el id del curso y el valor es el nombre corto del curso.
    */
    public function getCursos()
    {
        try {
            $sql = "SELECT id, nombreCorto FROM cursos ORDER BY nombreCorto";
            $db = $this->db();
            $stmt = $db->prepare($sql);
            // tipo fectch para lista dinámica de cursos
            $stmt->setFetchMode(PDO::FETCH_KEY_PAIR);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new HttpException(
                DEBUG ? "Error al obtener los cursos: " . $e->getMessage() : "Error al obtener los cursos.", 
                500, 
                $e
            );
        }
    }
}