<?php
declare(strict_types=1);

$base = '../../';
require_once __DIR__ . '/../../includes/init.php';

$tiendaModel = new Tienda($db);
$buscar  = query_param('q');
$tiendas = $tiendaModel->getAll($buscar);

$pageTitle  = 'Tiendas';
$activeMenu = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <h1><i class="bi bi-shop text-primary"></i> Tiendas</h1>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
</div>

<div class="card">
    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span>Red de distribución <span class="badge text-bg-primary rounded-pill ms-1"><?= count($tiendas) ?></span></span>
        <form method="get" class="d-flex gap-2" role="search">
            <input type="search" name="q" value="<?= e($buscar) ?>" class="form-control form-control-sm"
                   placeholder="Buscar por ID, nombre, ciudad…" aria-label="Buscar tiendas">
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
                <th>ID</th>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Estado</th>
                <th>País</th>
                <th>C.P.</th>
                <th>Términos</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td><span class="badge text-bg-light border"><?= e($t['id_tienda']) ?></span></td>
                    <td class="fw-medium"><?= e($t['nombre_tienda']) ?></td>
                    <td><?= e($t['direcc_tienda']) ?></td>
                    <td><?= e($t['ciudad']) ?></td>
                    <td><?= e($t['estado']) ?></td>
                    <td><?= e($t['pais']) ?></td>
                    <td><?= e($t['cod_postal']) ?></td>
                    <td><?= e($t['terminos']) ?></td>
                    <td class="actions text-end">
                        <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$tiendas): ?>
                <tr>
                    <td colspan="9" class="text-center text-secondary py-5">
                        <?= $buscar !== '' ? 'Ninguna tienda coincide con la búsqueda.' : 'No hay tiendas registradas.' ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
