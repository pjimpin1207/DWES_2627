
<div class="card">
    <div class="card-header"><H4>PANEL CONTROL ALUMNOS</H4></div>
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead>
                <!-- carga el menú de alumnos -->
                <?php $this->partialView('alumno/partials/alumno.menu'); ?>
            </thead>
            <thead>
                <tr>
                    <th class="text-end">Id</th>
                    <th>Alumno</th>
                    <th>Email</th>
                    <th>Nacionalidad</th>
                    <th>DNI</th>
                    <th>Curso</th>
                    <th class="text-end">Edad</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnos as $a): ?>
                    <tr>
                        <td class="text-end"><?= (int) $a['id'] ?></td>
                        <td><?= e($a['alumno']) ?></td>
                        <td><?= e($a['email']) ?></td>
                        <td><?= e($a['nacionalidad']) ?></td>
                        <td><?= e($a['dni']) ?></td>
                        <td><?= e($a['curso']) ?></td>
                        <td class="text-end"><?= (int) $a['edad'] ?></td>
                        <td class="text-end">
                            <!-- mostrar: TODO (alumnos) implementar alumno/show en controlador, modelo y vista -->
                            <a class="btn btn-sm btn-outline-primary" title="Ver" href="<?= url('alumno/show/' . (int) $a['id']) ?>"><i class="bi bi-eye"></i></a>
                            <!-- Editar: TODO (alumnos) implementar alumno/edit y alumno/update -->
                            <a class="btn btn-sm btn-outline-success" title="Editar" href="<?= url('alumno/edit/' . (int) $a['id']) ?>"><i class="bi bi-pencil"></i></a>
                            <!-- Eliminar: TODO (alumnos) implementar alumno/delete (se envía por POST) -->
                            <form class="d-inline" method="post" action="<?= url('alumno/delete/' . (int) $a['id']) ?>"
                                onsubmit="return confirm('¿Eliminar alumno?');">
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer">Total Filas: <?= $alumnos->rowCount() ?></div>
</div>