<?php
declare(strict_types=1);

$base = '';
require_once __DIR__ . '/includes/init.php';

$tiendaModel     = new Tienda($db);
$tituloModel     = new Titulo($db);
$publicadorModel = new Publicador($db);

$totalTiendas     = $tiendaModel->count();
$totalTitulos     = $tituloModel->count();
$totalPublicadores = $publicadorModel->count();
$porTipo          = $tituloModel->countPorTipo();
$masVendidos      = $tituloModel->getMasVendidos(5);
$unidadesVendidas = $tituloModel->sumTotalVentas();

$pageTitle  = 'Inicio';
$activeMenu = 'inicio';
require __DIR__ . '/includes/header.php';
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <h1>Panel de control</h1>
    <div class="d-flex gap-2">
        <a href="views/tiendas/crear.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
        <a href="views/titulos/crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nuevo título</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['Tiendas',          $totalTiendas,      'bi-shop',          '#3b5bdb', 'views/tiendas/index.php'],
        ['Títulos',          $totalTitulos,      'bi-book',          '#2f9e44', 'views/titulos/index.php'],
        ['Editoriales',      $totalPublicadores, 'bi-buildings',     '#1098ad', null],
        ['Unidades vendidas', $unidadesVendidas, 'bi-graph-up-arrow', '#f08c00', null],
    ];
    foreach ($stats as [$label, $valor, $icono, $color, $url]): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100" style="--accent: <?= $color ?>">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label mb-1"><?= e($label) ?></div>
                        <div class="stat-value"><?= number($valor) ?></div>
                        <?php if ($url): ?>
                            <a href="<?= e($url) ?>" class="small text-decoration-none">Ver listado <i class="bi bi-arrow-right"></i></a>
                        <?php endif; ?>
                    </div>
                    <i class="bi <?= $icono ?> stat-icon"></i>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header py-3"><i class="bi bi-trophy text-warning"></i> Títulos más vendidos</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                    <tr><th>Código</th><th>Título</th><th>Editorial</th><th class="text-end">Ventas</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($masVendidos as $t): ?>
                        <tr>
                            <td><span class="badge text-bg-light border"><?= e($t['id_titulo']) ?></span></td>
                            <td class="titulo-cell text-truncate"><?= e($t['titulo']) ?></td>
                            <td class="text-secondary"><?= e($t['nombre_pub'] ?? '—') ?></td>
                            <td class="text-end fw-semibold"><?= number($t['total_ventas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$masVendidos): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-4">Sin datos de ventas.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header py-3"><i class="bi bi-tags text-primary"></i> Títulos por tipo</div>
            <div class="card-body">
                <?php foreach ($porTipo as $fila):
                    $pct = $totalTitulos > 0 ? round($fila['total'] * 100 / $totalTitulos) : 0; ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-medium"><?= e($fila['tipo']) ?></span>
                            <span class="text-secondary"><?= (int) $fila['total'] ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="progress" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" style="height: .5rem;">
                            <div class="progress-bar" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$porTipo): ?>
                    <p class="text-secondary mb-0">Todavía no hay títulos registrados.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
