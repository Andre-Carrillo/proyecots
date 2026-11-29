<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Matrícula <?= esc(config('Matricula')->periodo) ?> | <?= esc(config('Matricula')->escuela) ?> - UNMSM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f2f4f8; }
        .navbar-unmsm { background-color: #6b1d2c; }
        .navbar-brand { font-weight: 600; letter-spacing: .5px; }
        .brand-badge {
            background: #fff; color: #6b1d2c; font-weight: 700;
            padding: .15rem .5rem; border-radius: .35rem; letter-spacing: 1px;
        }
        .card { border: 0; box-shadow: 0 4px 18px rgba(30, 41, 59, .08); }
        .card-header { background-color: #fff; border-bottom: 1px solid #e5e7eb; font-weight: 600; }
        .tabla-cursos th { background-color: #eef2f7; }
        .franja { background: #fff; border-bottom: 1px solid #e5e7eb; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark navbar-unmsm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= site_url(route_to('matricula.index')) ?>">
            <span class="brand-badge">UNMSM</span>
            <span class="small fw-normal text-white-50 d-none d-md-inline">Matrícula <?= esc(config('Matricula')->periodo) ?></span>
        </a>
        <ul class="navbar-nav flex-row gap-3 me-auto ms-lg-4">
            <li class="nav-item"><a class="nav-link" href="<?= site_url(route_to('matricula.index')) ?>">Matricular</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= site_url(route_to('alumno.nuevo')) ?>">Registrar alumno</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= site_url(route_to('alumno.index')) ?>">Alumnos</a></li>
        </ul>
        <span class="navbar-text text-white-50 small d-none d-xl-inline">
            <?= esc(config('Matricula')->facultad) ?>
        </span>
    </div>
</nav>

<div class="franja">
    <div class="container py-2 small text-muted d-flex flex-wrap gap-2">
        <span><?= esc(config('Matricula')->universidad) ?></span>
        <span>&middot;</span>
        <span><?= esc(config('Matricula')->facultad) ?></span>
        <span>&middot;</span>
        <span class="fw-semibold text-dark"><?= esc(config('Matricula')->escuela) ?></span>
    </div>
</div>

<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('info')): ?>
        <div class="alert alert-info"><?= esc(session()->getFlashdata('info')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('contenido') ?>
</main>

<footer class="text-center text-muted small py-4">
    <?= esc(config('Matricula')->universidad) ?> &middot; <?= esc(config('Matricula')->facultad) ?><br>
    Sistema de Matrícula &middot; CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> &middot; XAMPP &middot; MySQL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
