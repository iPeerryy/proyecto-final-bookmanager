<?php
declare(strict_types=1);

$base = '../../';
require_once __DIR__ . '/../../includes/init.php';

$tiendaModel = new Tienda($db);
$valores = ['pais' => 'USA', 'terminos' => 'Net 30'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = $_POST;

    if (!csrf_valid()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tiendaModel->create($_POST)) {
        flash('success', 'Tienda "' . $tiendaModel->getNombreTienda() . '" creada correctamente.');
        redirect('index.php');
    } else {
        $errores = $tiendaModel->getErrors();
    }
}

$pageTitle  = 'Nueva tienda';
$activeMenu = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nueva</li>
    </ol>
</nav>

<div class="card" style="max-width: 900px;">
    <div class="card-header py-3"><i class="bi bi-plus-circle text-primary"></i> Registrar nueva tienda</div>
    <div class="card-body p-4">
        <?php if ($errores): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i>
                <?= e($errores['general'] ?? 'Revisa los campos marcados en rojo.') ?>
            </div>
        <?php endif; ?>

        <?php
        $esEdicion  = false;
        $textoBoton = 'Guardar tienda';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
