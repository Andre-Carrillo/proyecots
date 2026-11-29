<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Matrícula de cursos</h4>
        <small class="text-muted">
            <?= esc($estudiante['apellidos'] . ', ' . $estudiante['nombres']) ?>
            &middot; Código <?= esc($estudiante['codigo']) ?>
            &middot; Ciclo <?= esc($estudiante['ciclo']) ?>
            &middot; Periodo <?= esc($periodo) ?>
        </small>
    </div>
    <span class="badge text-bg-warning">REGISTRADO - NO MATRICULADO</span>
</div>

<div class="card">
    <div class="card-header">Cursos disponibles</div>
    <div class="card-body p-0">
        <form action="<?= site_url(route_to('matricula.registrar')) ?>" method="post" id="form-matricula">
            <?= csrf_field() ?>
            <input type="hidden" name="codigo" value="<?= esc($estudiante['codigo']) ?>">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 tabla-cursos">
                    <thead>
                    <tr>
                        <th style="width: 40px;"></th>
                        <th>Código</th>
                        <th>Curso</th>
                        <th class="text-center">Créditos</th>
                        <th>Docente</th>
                        <th>Horario</th>
                        <th class="text-center">Vacantes</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($cursos as $curso): ?>
                        <?php
                        $disponibles = (int) $curso['vacantes'] - (int) $curso['inscritos'];
                        $sinVacantes = $disponibles <= 0;
                        ?>
                        <tr>
                            <td>
                                <input class="form-check-input curso-check"
                                       type="checkbox"
                                       name="cursos[]"
                                       value="<?= esc($curso['id']) ?>"
                                       data-creditos="<?= esc($curso['creditos']) ?>"
                                       <?= $sinVacantes ? 'disabled' : '' ?>>
                            </td>
                            <td><?= esc($curso['codigo']) ?></td>
                            <td><?= esc($curso['nombre']) ?></td>
                            <td class="text-center"><?= esc($curso['creditos']) ?></td>
                            <td><?= esc($curso['docente']) ?></td>
                            <td class="text-nowrap small"><?= esc($curso['horario']) ?></td>
                            <td class="text-center">
                                <?php if ($sinVacantes): ?>
                                    <span class="badge text-bg-secondary">Sin vacantes</span>
                                <?php else: ?>
                                    <?= esc($disponibles) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if ($cursos === []): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay cursos registrados para este periodo.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-top">
                <div class="small text-muted">
                    Cursos seleccionados: <strong id="contador">0</strong> de <?= esc($maxCursos) ?>
                    &middot; Créditos: <strong id="creditos">0</strong>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url(route_to('matricula.index')) ?>" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary" id="btn-matricular">Matricularme</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        const maxCursos = <?= (int) $maxCursos ?>;
        const checks = document.querySelectorAll('.curso-check');
        const contador = document.getElementById('contador');
        const creditos = document.getElementById('creditos');
        const boton = document.getElementById('btn-matricular');

        function actualizar() {
            let seleccionados = 0;
            let totalCreditos = 0;

            checks.forEach(function (check) {
                if (check.checked) {
                    seleccionados++;
                    totalCreditos += parseInt(check.dataset.creditos, 10) || 0;
                }
            });

            contador.textContent = seleccionados;
            creditos.textContent = totalCreditos;
            boton.disabled = seleccionados === 0 || seleccionados > maxCursos;
        }

        checks.forEach(function (check) {
            check.addEventListener('change', function () {
                if (document.querySelectorAll('.curso-check:checked').length > maxCursos) {
                    check.checked = false;
                    alert('Solo puedes matricular hasta ' + maxCursos + ' cursos.');
                }
                actualizar();
            });
        });

        actualizar();
    })();
</script>
<?= $this->endSection() ?>
