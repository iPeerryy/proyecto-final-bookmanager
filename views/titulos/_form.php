<?php
/**
 * Formulario compartido por crear.php y editar.php.
 *
 * Espera: $valores, $errores, $esEdicion, $textoBoton,
 *         $publicadores (de $tituloModel->getPublicadores()),
 *         $tipos (de $tituloModel->getTipos()).
 */
$v = fn (string $campo): string => e($valores[$campo] ?? '');
$idPubSel = (string) ($valores['id_pub'] ?? '');
?>
<form method="post" novalidate>
    <?= csrf_field() ?>

    <div class="row g-3">
        <div class="col-md-3">
            <label for="id_titulo" class="form-label">Código <span class="req">*</span></label>
            <input type="text" id="id_titulo" name="id_titulo" maxlength="6"
                   class="form-control text-uppercase<?= invalid_class($errores, 'id_titulo') ?>"
                   value="<?= $v('id_titulo') ?>" <?= $esEdicion ? 'readonly' : 'required autofocus' ?>>
            <?= field_error($errores, 'id_titulo') ?>
            <div class="form-text"><?= $esEdicion ? 'El código no se puede modificar.' : '2 letras + 4 dígitos, ej. PC2024.' ?></div>
        </div>

        <div class="col-md-9">
            <label for="titulo" class="form-label">Título <span class="req">*</span></label>
            <input type="text" id="titulo" name="titulo" maxlength="60" required
                   class="form-control<?= invalid_class($errores, 'titulo') ?>"
                   value="<?= $v('titulo') ?>" <?= $esEdicion ? 'autofocus' : '' ?>>
            <?= field_error($errores, 'titulo') ?>
        </div>

        <div class="col-md-6">
            <label for="id_pub" class="form-label">Editorial <span class="req">*</span></label>
            <select id="id_pub" name="id_pub" required class="form-select<?= invalid_class($errores, 'id_pub') ?>">
                <option value="">— Selecciona una editorial —</option>
                <?php foreach ($publicadores as $p): ?>
                    <option value="<?= e($p['id_pub']) ?>" <?= $idPubSel === $p['id_pub'] ? 'selected' : '' ?>>
                        <?= e($p['nombre_pub']) ?> (<?= e($p['ciudad']) ?>, <?= e($p['estado']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errores, 'id_pub') ?>
        </div>

        <div class="col-md-6">
            <label for="tipo" class="form-label">Tipo <span class="req">*</span></label>
            <input type="text" id="tipo" name="tipo" maxlength="15" list="lista-tipos" required
                   class="form-control<?= invalid_class($errores, 'tipo') ?>"
                   value="<?= $v('tipo') ?>" placeholder="business, psychology…">
            <datalist id="lista-tipos">
                <?php foreach ($tipos as $tipo): ?>
                    <option value="<?= e($tipo) ?>">
                <?php endforeach; ?>
            </datalist>
            <?= field_error($errores, 'tipo') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="precio" class="form-label">Precio ($)</label>
            <input type="number" id="precio" name="precio" min="0" step="0.01"
                   class="form-control<?= invalid_class($errores, 'precio') ?>"
                   value="<?= $v('precio') ?>">
            <?= field_error($errores, 'precio') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="avance" class="form-label">Avance ($)</label>
            <input type="number" id="avance" name="avance" min="0" step="0.01"
                   class="form-control<?= invalid_class($errores, 'avance') ?>"
                   value="<?= $v('avance') ?>">
            <?= field_error($errores, 'avance') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="total_ventas" class="form-label">Total ventas</label>
            <input type="number" id="total_ventas" name="total_ventas" min="0" step="1"
                   class="form-control<?= invalid_class($errores, 'total_ventas') ?>"
                   value="<?= $v('total_ventas') ?>">
            <?= field_error($errores, 'total_ventas') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="fecha_pub" class="form-label">Fecha de publicación <span class="req">*</span></label>
            <input type="date" id="fecha_pub" name="fecha_pub" required
                   class="form-control<?= invalid_class($errores, 'fecha_pub') ?>"
                   value="<?= $v('fecha_pub') ?>">
            <?= field_error($errores, 'fecha_pub') ?>
        </div>

        <div class="col-12">
            <label for="notas" class="form-label">Notas</label>
            <textarea id="notas" name="notas" rows="3" maxlength="255"
                      class="form-control<?= invalid_class($errores, 'notas') ?>"><?= $v('notas') ?></textarea>
            <?= field_error($errores, 'notas') ?>
            <div class="form-text">Máximo 255 caracteres. Precio, avance y ventas pueden quedar vacíos.</div>
        </div>

        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="contrato" name="contrato" value="1"
                    <?= !empty($valores['contrato']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="contrato">Contrato firmado</label>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($textoBoton) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
