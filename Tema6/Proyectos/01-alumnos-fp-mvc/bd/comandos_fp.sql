-- Documento para instrucciones sql a usar en la base de datos fp - alumnos.
USE fp;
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