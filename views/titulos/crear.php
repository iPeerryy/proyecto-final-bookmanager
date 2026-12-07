<?php
declare(strict_types=1);

$base = '../../';
require_once __DIR__ . '/../../includes/init.php';

$tituloModel  = new Titulo($db);
$publicadores = $tituloModel->getPublicadores(); // carga el <select> de editoriales
$tipos        = $tituloModel->getTipos();

$valores = ['fecha_pub' => date('Y-m-d'), 'contrato' => '1'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = $_POST;

    if (!csrf_valid()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tituloModel->create($_POST)) {
        flash('success', 'Título "' . $tituloModel->getTitulo() . '" creado correctamente.');
        redirect('index.php');
    } else {
        $errores = $tituloModel->getErrors();
    }
}

$pageTitle  = 'Nuevo título';
$activeMenu = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nuevo</li>
    </ol>
</nav>

<div class="card" style="max-width: 900px;">
    <div class="card-header py-3"><i class="bi bi-plus-circle text-primary"></i> Registrar nuevo título</div>
    <div class="card-body p-4">
        <?php if ($errores): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i>
                <?= e($errores['general'] ?? 'Revisa los campos marcados en rojo.') ?>
            </div>
        <?php endif; ?>

        <?php
        $esEdicion  = false;
        $textoBoton = 'Guardar título';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
