<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-danger">
            <div class="card-header text-danger">Consulta de matrícula</div>
            <div class="card-body text-center">
                <h4 class="text-danger mb-3">NO EXISTE</h4>
                <p class="mb-1">El código <strong><?= esc($codigo) ?></strong> no corresponde a ningún estudiante registrado.</p>
                <p class="text-muted small">Periodo consultado: <?= esc($periodo) ?></p>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="<?= site_url(route_to('alumno.nuevo')) ?>?codigo=<?= esc($codigo, 'url') ?>"
                       class="btn btn-primary">Registrarme</a>
                    <a href="<?= site_url(route_to('matricula.index')) ?>" class="btn btn-outline-secondary">
                        Volver a consultar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
