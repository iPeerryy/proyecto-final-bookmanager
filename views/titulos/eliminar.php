<?php
declare(strict_types=1);

$base = '../../';
require_once __DIR__ . '/../../includes/init.php';

$tituloModel = new Titulo($db);
$id = strtoupper(query_param('id'));
$titulo = $id !== '' ? $tituloModel->getById($id) : null;

if ($titulo === null) {
    flash('warning', 'El título solicitado no existe.');
    redirect('index.php');
}

// Ejecución: solo por POST y con token válido.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        flash('danger', 'La sesión expiró. Inténtalo de nuevo.');
        redirect('eliminar.php?id=' . urlencode($id));
    }

    if ($tituloModel->delete($id)) {
        flash('success', 'Título "' . $titulo['titulo'] . '" eliminado.');
    } else {
        $errores = $tituloModel->getErrors();
        flash('danger', reset($errores) ?: 'No se pudo eliminar el título.');
    }
    redirect('index.php');
}

$relacionados = $tituloModel->getRelacionados($id);

$pageTitle  = 'Eliminar título';
$activeMenu = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Eliminar <?= e($id) ?></li>
    </ol>
</nav>

<div class="card border-danger" style="max-width: 700px;">
    <div class="card-header py-3 text-danger"><i class="bi bi-trash"></i> Confirmar eliminación</div>
    <div class="card-body p-4">
        <p>¿Seguro que deseas eliminar este título? Esta acción no se puede deshacer.</p>

        <dl class="row mb-4">
            <dt class="col-sm-4">Código</dt>      <dd class="col-sm-8"><?= e($titulo['id_titulo']) ?></dd>
            <dt class="col-sm-4">Título</dt>      <dd class="col-sm-8"><?= e($titulo['titulo']) ?></dd>
            <dt class="col-sm-4">Tipo</dt>        <dd class="col-sm-8"><?= e($titulo['tipo']) ?></dd>
            <dt class="col-sm-4">Editorial</dt>   <dd class="col-sm-8"><?= e($titulo['nombre_pub'] ?? $titulo['id_pub']) ?></dd>
            <dt class="col-sm-4">Precio</dt>      <dd class="col-sm-8"><?= money($titulo['precio']) ?></dd>
        </dl>

        <?php if ($relacionados): ?>
            <div class="alert alert-warning mb-4">
                <strong><i class="bi bi-exclamation-triangle"></i> No se puede eliminar.</strong>
                Este título tiene registros asociados:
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
