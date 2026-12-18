<div class="card">
    <div class="card-header">FORMULARIO DE ALTA DE ALUMNOS</div>
    <div class="card-body">
        <form action="<?= url('alumno/create') ?>" method="POST">
            <table class="table table-striped align-middle">

                <tbody>
                    <!-- Formulario para crear un nuevo alumno -->

                    <!-- campo nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="nombre" required>
                    </div>

                    <!-- campo apellidos -->
                    <div class="mb-3">
                        <label for="apellidos" class="form-label">Apellidos:</label>
                        <input type="text" class="form-control" name="apellidos" required>
                    </div>

                    <!-- campo email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <!-- campo dni -->
                    <div class="mb-3">
                        <label for="email" class="form-label">DNI:</label>
                        <input type="text" class="form-control" name="dni" required>
                    </div>

                    <!-- campo teléfono -->
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono:</label>
                        <input type="tel" class="form-control" name="telefono" required>
                    </div>

                    <!-- campo nacionalidad -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Nacionalidad:</label>
                        <input type="text" class="form-control" name="nacionalidad" required>
                    </div>

                    <!-- campo fecha nacimiento -->
                    <div class="mb-3">
                        <label for="fecha_nac" class="form-label">Fecha Nacimiento:</label>
                        <input type="date" class="form-control" name="fecha_nac" required>
                    </div>

                    <!-- Select Dinámico Cursos -->
                    <div class="mb-3">
                        <label for="curso" class="form-label">Cursos:</label>
                        <select class="form-select" name="curso_id" required>
                            <option selected disabled>Seleccione Curso</option>
                            <!-- mostrar lista marcas -->
                            <?php foreach ($this->cursos as $indice => $curso): ?>
                                <option value="<?= $indice ?>">
                                    <?= $curso ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </tbody>
                <tfoot>
                    <tr>
                        <!-- botones de acción -->
                        <td colspan="7" class="text-end">
                            <a class="btn btn-secondary" href="<?= url('alumno') ?>" role="button"
                                onclick="return confirm('Confimar cancelación ALUMNO')">Cancelar</a>
                            <button type="reset" class="btn btn-secondary" onclick="return confirm('Confimar reseteo alumno')">Limpiar</button>
                            <button type="submit" class="btn btn-primary">Guardar Alumno</button>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </form>
    </div>
   
</div>