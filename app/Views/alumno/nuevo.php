<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Registrar alumno</div>
            <div class="card-body">
                <?php $errores = session()->getFlashdata('errores') ?? []; ?>
                <?php if ($errores): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url(route_to('alumno.guardar')) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="codigo" class="form-label">Código de matrícula</label>
                            <input type="text" class="form-control text-uppercase" id="codigo" name="codigo"
                                   value="<?= esc($codigo ?? '') ?>" maxlength="12" required>
                        </div>
                        <div class="col-md-6">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="dni" name="dni"
                                   value="<?= esc(old('dni') ?? '') ?>" maxlength="8" inputmode="numeric" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres"
                                   value="<?= esc(old('nombres') ?? '') ?>" maxlength="80" required>
                        </div>
                        <div class="col-md-6">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos"
                                   value="<?= esc(old('apellidos') ?? '') ?>" maxlength="80" required>
                        </div>
                        <div class="col-md-8">
                            <label for="email" class="form-label">Correo (opcional)</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= esc(old('email') ?? '') ?>" maxlength="120">
                        </div>
                        <div class="col-md-4">
                            <label for="ciclo" class="form-label">Ciclo</label>
                            <input type="number" class="form-control" id="ciclo" name="ciclo"
                                   value="<?= esc(old('ciclo') ?? '1') ?>" min="1" max="12" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Registrar</button>
                        <a href="<?= site_url(route_to('matricula.index')) ?>" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
