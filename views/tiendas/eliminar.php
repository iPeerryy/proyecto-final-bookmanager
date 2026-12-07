<?php
declare(strict_types=1);

$base = '../../';
require_once __DIR__ . '/../../includes/init.php';

$tiendaModel = new Tienda($db);
$id = query_param('id');
$tienda = $id !== '' ? $tiendaModel->getById($id) : null;

if ($tienda === null) {
    flash('warning', 'La tienda solicitada no existe.');
    redirect('index.php');
}

// Ejecución: solo por POST y con token válido (un enlace GET nunca borra datos).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        flash('danger', 'La sesión expiró. Inténtalo de nuevo.');
        redirect('eliminar.php?id=' . urlencode($id));
    }

    if ($tiendaModel->delete($id)) {
        flash('success', 'Tienda "' . $tienda['nombre_tienda'] . '" eliminada.');
    } else {
        $errores = $tiendaModel->getErrors();
        flash('danger', reset($errores) ?: 'No se pudo eliminar la tienda.');
    }
    redirect('index.php');
}

$relacionados = $tiendaModel->getRelacionados($id);

$pageTitle  = 'Eliminar tienda';
$activeMenu = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
        <li class="breadcrumb-item active" aria-current="page">Eliminar <?= e($id) ?></li>
    </ol>
</nav>

<div class="card border-danger" style="max-width: 700px;">
    <div class="card-header py-3 text-danger"><i class="bi bi-trash"></i> Confirmar eliminación</div>
    <div class="card-body p-4">
        <p>¿Seguro que deseas eliminar esta tienda? Esta acción no se puede deshacer.</p>

        <dl class="row mb-4">
            <dt class="col-sm-4">ID</dt>        <dd class="col-sm-8"><?= e($tienda['id_tienda']) ?></dd>
            <dt class="col-sm-4">Nombre</dt>    <dd class="col-sm-8"><?= e($tienda['nombre_tienda']) ?></dd>
            <dt class="col-sm-4">Dirección</dt> <dd class="col-sm-8"><?= e($tienda['direcc_tienda']) ?></dd>
            <dt class="col-sm-4">Ubicación</dt> <dd class="col-sm-8"><?= e(trim($tienda['ciudad'] . ', ' . $tienda['estado'] . ' ' . $tienda['pais'], ', ')) ?></dd>
        </dl>

        <?php if ($relacionados): ?>
            <div class="alert alert-warning mb-4">
                <strong><i class="bi bi-exclamation-triangle"></i> No se puede eliminar.</strong>
                Esta tienda tiene registros asociados:
                <ul class="mb-0 mt-2">
                    <?php foreach ($relacionados as $tipo => $cantidad): ?>
                        <li><?= (int) $cantidad ?> <?= e($tipo) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" class="d-flex gap-2">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger" <?= $relacionados ? 'disabled' : '' ?>>
                <i class="bi bi-trash"></i> Sí, eliminar
            </button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
