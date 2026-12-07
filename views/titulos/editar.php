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

$publicadores = $tituloModel->getPublicadores();
$tipos        = $tituloModel->getTipos();

// Formulario precargado (la fecha DATETIME se recorta a YYYY-MM-DD para el input date).
$valores = $titulo;
$valores['fecha_pub'] = substr((string) $titulo['fecha_pub'], 0, 10);
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = array_merge($_POST, ['id_titulo' => $id]);

    if (!csrf_valid()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } elseif ($tituloModel->update($id, $_POST)) {
        flash('success', 'Título "' . $tituloModel->getTitulo() . '" actualizado correctamente.');
        redirect('index.php');
    } else {
        $errores = $tituloModel->getErrors();
    }
}

$pageTitle  = 'Editar título';
$activeMenu = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Editar <?= e($id) ?></li>
    </ol>
</nav>

<div class="card" style="max-width: 900px;">
    <div class="card-header py-3"><i class="bi bi-pencil-square text-primary"></i> Editar título: <?= e($titulo['titulo']) ?></div>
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
