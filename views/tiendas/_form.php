<?php
/**
 * Formulario compartido por crear.php y editar.php.
 *
 * Espera: $valores (array con los datos), $errores (array campo => mensaje),
 *         $esEdicion (bool), $textoBoton (string).
 */
$v = fn (string $campo): string => e($valores[$campo] ?? '');
?>
<form method="post" novalidate>
    <?= csrf_field() ?>

    <div class="row g-3">
        <div class="col-md-3">
            <label for="id_tienda" class="form-label">ID tienda <span class="req">*</span></label>
            <input type="text" id="id_tienda" name="id_tienda" maxlength="4" inputmode="numeric"
                   class="form-control<?= invalid_class($errores, 'id_tienda') ?>"
                   value="<?= $v('id_tienda') ?>" <?= $esEdicion ? 'readonly' : 'required autofocus' ?>>
            <?= field_error($errores, 'id_tienda') ?>
            <div class="form-text"><?= $esEdicion ? 'El ID no se puede modificar.' : 'Hasta 4 dígitos, ej. 7070.' ?></div>
        </div>

        <div class="col-md-9">
            <label for="nombre_tienda" class="form-label">Nombre de la tienda <span class="req">*</span></label>
            <input type="text" id="nombre_tienda" name="nombre_tienda" maxlength="40" required
                   class="form-control<?= invalid_class($errores, 'nombre_tienda') ?>"
                   value="<?= $v('nombre_tienda') ?>" <?= $esEdicion ? 'autofocus' : '' ?>>
            <?= field_error($errores, 'nombre_tienda') ?>
        </div>

        <div class="col-md-8">
            <label for="direcc_tienda" class="form-label">Dirección <span class="req">*</span></label>
            <input type="text" id="direcc_tienda" name="direcc_tienda" maxlength="40" required
                   class="form-control<?= invalid_class($errores, 'direcc_tienda') ?>"
                   value="<?= $v('direcc_tienda') ?>">
            <?= field_error($errores, 'direcc_tienda') ?>
        </div>

        <div class="col-md-4">
            <label for="ciudad" class="form-label">Ciudad <span class="req">*</span></label>
            <input type="text" id="ciudad" name="ciudad" maxlength="15" required
                   class="form-control<?= invalid_class($errores, 'ciudad') ?>"
                   value="<?= $v('ciudad') ?>">
            <?= field_error($errores, 'ciudad') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="estado" class="form-label">Estado</label>
            <input type="text" id="estado" name="estado" maxlength="2" placeholder="CA"
                   class="form-control text-uppercase<?= invalid_class($errores, 'estado') ?>"
                   value="<?= $v('estado') ?>">
            <?= field_error($errores, 'estado') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="pais" class="form-label">País</label>
            <input type="text" id="pais" name="pais" maxlength="3" placeholder="USA"
                   class="form-control text-uppercase<?= invalid_class($errores, 'pais') ?>"
                   value="<?= $v('pais') ?>">
            <?= field_error($errores, 'pais') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="cod_postal" class="form-label">Código postal</label>
            <input type="text" id="cod_postal" name="cod_postal" maxlength="5" inputmode="numeric"
                   class="form-control<?= invalid_class($errores, 'cod_postal') ?>"
                   value="<?= $v('cod_postal') ?>">
            <?= field_error($errores, 'cod_postal') ?>
        </div>

        <div class="col-6 col-md-3">
            <label for="terminos" class="form-label">Términos de pago</label>
            <input type="text" id="terminos" name="terminos" maxlength="6" list="lista-terminos"
                   class="form-control<?= invalid_class($errores, 'terminos') ?>"
                   value="<?= $v('terminos') ?>">
            <datalist id="lista-terminos">
                <?php foreach (Tienda::TERMINOS as $termino): ?>
                    <option value="<?= e($termino) ?>">
                <?php endforeach; ?>
            </datalist>
            <?= field_error($errores, 'terminos') ?>
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($textoBoton) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
