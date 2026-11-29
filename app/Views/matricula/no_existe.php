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

                <a href="<?= site_url(route_to('matricula.index')) ?>" class="btn btn-outline-secondary mt-3">
                    Volver a consultar
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
