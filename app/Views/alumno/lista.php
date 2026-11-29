<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Alumnos</h4>
    <a href="<?= site_url(route_to('alumno.nuevo')) ?>" class="btn btn-primary btn-sm">Registrar alumno</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tabla-cursos">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Apellidos y nombres</th>
                    <th>Email</th>
                    <th class="text-center">Ciclo</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($alumnos as $a): ?>
                    <tr>
                        <td><?= esc($a['codigo']) ?></td>
                        <td><?= esc($a['apellidos'] . ', ' . $a['nombres']) ?></td>
                        <td><?= esc($a['email'] ?? '') ?></td>
                        <td class="text-center"><?= esc($a['ciclo']) ?></td>
                        <td>
                            <span class="badge text-bg-<?= $a['estado'] === 'activo' ? 'success' : 'secondary' ?>">
                                <?= esc($a['estado']) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <?php if ($a['estado'] === 'activo'): ?>
                                <a class="btn btn-outline-primary btn-sm"
                                   href="<?= site_url(route_to('matricula.estado', $a['codigo'])) ?>">Matrícula</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($alumnos === []): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay alumnos registrados.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
