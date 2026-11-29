<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Mis cursos matriculados</h4>
        <small class="text-muted">
            <?= esc($estudiante['apellidos'] . ', ' . $estudiante['nombres']) ?>
            &middot; Código <?= esc($estudiante['codigo']) ?>
            &middot; Ciclo <?= esc($estudiante['ciclo']) ?>
            <?php if (! empty($estudiante['email'])): ?>&middot; <?= esc($estudiante['email']) ?><?php endif; ?>
            &middot; Periodo <?= esc($periodo) ?>
        </small>
    </div>
    <span class="badge text-bg-success">MATRICULADO</span>
</div>

<div class="card">
    <div class="card-header">Cursos en los que estás matriculado</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabla-cursos">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Curso</th>
                    <th class="text-center">Créditos</th>
                    <th>Docente</th>
                    <th>Horario</th>
                    <th>Fecha de matrícula</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($cursos as $curso): ?>
                    <tr>
                        <td><?= esc($curso['codigo']) ?></td>
                        <td><?= esc($curso['nombre']) ?></td>
                        <td class="text-center"><?= esc($curso['creditos']) ?></td>
                        <td><?= esc($curso['docente']) ?></td>
                        <td class="text-nowrap small"><?= esc($curso['horario']) ?></td>
                        <td><?= esc(date('d/m/Y H:i', strtotime($curso['fecha']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Total de cursos: <?= count($cursos) ?></th>
                    <th class="text-center"><?= esc($totalCreditos) ?></th>
                    <th colspan="3"></th>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <div class="card-body border-top">
        <div class="d-flex gap-2">
            <a href="<?= site_url(route_to('matricula.index')) ?>" class="btn btn-outline-secondary">Consultar otro código</a>
            <form action="<?= site_url(route_to('matricula.anular', $estudiante['codigo'])) ?>" method="post"
                  onsubmit="return confirm('¿Seguro que deseas anular tu matrícula?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger">Anular matrícula</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
