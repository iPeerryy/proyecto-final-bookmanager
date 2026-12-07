<?php
declare(strict_types=1);

$base = '../../';
require_once __DIR__ . '/../../includes/init.php';

$tituloModel = new Titulo($db);
$buscar  = query_param('q');
$titulos = $tituloModel->getAll($buscar);

$pageTitle  = 'Títulos';
$activeMenu = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <h1><i class="bi bi-book text-primary"></i> Títulos</h1>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo título</a>
</div>

<div class="card">
    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span>Inventario de libros <span class="badge text-bg-primary rounded-pill ms-1"><?= count($titulos) ?></span></span>
        <form method="get" class="d-flex gap-2" role="search">
            <input type="search" name="q" value="<?= e($buscar) ?>" class="form-control form-control-sm"
                   placeholder="Buscar por código, título, tipo, editorial…" aria-label="Buscar títulos">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            <?php if ($buscar !== ''): ?>
                <a href="index.php" class="btn btn-sm btn-link text-decoration-none">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
            <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Editorial</th>
                <th class="text-end">Precio</th>
                <th class="text-end">Avance</th>
                <th class="text-end">Ventas</th>
                <th>Publicación</th>
                <th>Contrato</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($titulos as $t): ?>
                <tr>
                    <td><span class="badge text-bg-light border"><?= e($t['id_titulo']) ?></span></td>
                    <td class="titulo-cell">
                        <div class="fw-medium text-truncate" title="<?= e($t['titulo']) ?>"><?= e($t['titulo']) ?></div>
                        <?php if ($t['notas'] !== ''): ?>
                            <div class="small text-secondary text-truncate" title="<?= e($t['notas']) ?>"><?= e($t['notas']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge rounded-pill text-bg-secondary"><?= e($t['tipo']) ?></span></td>
                    <td><?= e($t['nombre_pub'] ?? $t['id_pub']) ?></td>
                    <td class="text-end"><?= money($t['precio']) ?></td>
                    <td class="text-end"><?= money($t['avance']) ?></td>
                    <td class="text-end"><?= number($t['total_ventas']) ?></td>
                    <td class="text-nowrap"><?= e(date('d/m/Y', strtotime($t['fecha_pub']))) ?></td>
                    <td>
                        <?= $t['contrato'] === '1'
                            ? '<span class="badge text-bg-success">Sí</span>'
                            : '<span class="badge text-bg-warning">No</span>' ?>
                    </td>
                    <td class="actions text-end">
                        <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$titulos): ?>
                <tr>
                    <td colspan="10" class="text-center text-secondary py-5">
                        <?= $buscar !== '' ? 'Ningún título coincide con la búsqueda.' : 'No hay títulos registrados.' ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
