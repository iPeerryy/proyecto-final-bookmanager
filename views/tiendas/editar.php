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

$valores = $tienda; // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = array_merge($_POST, ['id_tienda' => $id]);

    if (!csrf_valid()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tiendaModel->update($id, $_POST)) {
        flash('success', 'Tienda "' . $tiendaModel->getNombreTienda() . '" actualizada correctamente.');
        redirect('index.php');
    } else {
        $errores = $tiendaModel->getErrors();
    }
}

$pageTitle  = 'Editar tienda';
$activeMenu = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
        <li class="breadcrumb-item active" aria-current="page">Editar <?= e($id) ?></li>
    </ol>
</nav>

<div class="card" style="max-width: 900px;">
    <div class="card-header py-3"><i class="bi bi-pencil-square text-primary"></i> Editar tienda: <?= e($tienda['nombre_tienda']) ?></div>
    <div class="card-body p-4">
        <?php if ($errores): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i>
                <?= e($errores['general'] ?? 'Revisa los campos marcados en rojo.') ?>
            </div>
        <?php endif; ?>

        <?php
        $esEdicion  = true;
        $textoBoton = 'Guardar cambios';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
