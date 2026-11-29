<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Consulta de matrícula</div>
            <div class="card-body">
                <p class="text-muted mb-1">
                    Escuela Profesional de <strong><?= esc(config('Matricula')->escuela) ?></strong>
                </p>
                <p class="text-muted">
                    Ingresa tu código de matrícula para ver tu situación en el periodo
                    <strong><?= esc($periodo) ?></strong>.
                </p>

                <form action="<?= site_url(route_to('matricula.buscar')) ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="codigo" class="form-label">Código de matrícula</label>
                        <input type="text"
                               class="form-control form-control-lg text-uppercase"
                               id="codigo"
                               name="codigo"
                               value="<?= esc(old('codigo') ?? '') ?>"
                               placeholder="Ej: 20210123"
                               maxlength="12"
                               autocomplete="off"
                               required
                               autofocus>
                        <div class="form-text">Solo letras y números, sin espacios.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Consultar</button>
                </form>
            </div>
        </div>

        <details class="mt-3 text-muted small">
            <summary>Códigos de prueba (demo)</summary>
            <ul class="mb-0 mt-2">
                <li><code>20210123</code> &rarr; registrado y matriculado (3 cursos)</li>
                <li><code>20210789</code> &rarr; registrado y matriculado (6 cursos)</li>
                <li><code>20210456</code> &rarr; registrado, sin matrícula</li>
                <li><code>20210999</code> &rarr; registrado pero inactivo &rarr; NO EXISTE</li>
                <li><code>20219999</code> &rarr; no existe</li>
            </ul>
        </details>
    </div>
</div>
<?= $this->endSection() ?>
