<?php
/**
 * Página de error (conexión fallida o excepción no prevista).
 * Variables opcionales: $titulo, $mensaje, $detalle (solo si debug = true).
 */
$titulo  ??= 'No se pudo conectar a la base de datos';
$mensaje ??= 'Revisa los datos de config/config.php (host, nombre de la base de datos, usuario y contraseña) y que el servidor MySQL esté en marcha.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error · BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container" style="max-width: 640px;">
    <div class="card shadow-sm border-danger">
        <div class="card-body p-4">
            <h1 class="h4 text-danger mb-3"><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="mb-3"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (!empty($detalle)): ?>
                <pre class="bg-body-tertiary p-3 rounded small text-wrap"><?= htmlspecialchars($detalle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>
            <?php endif; ?>
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">Volver</a>
        </div>
    </div>
</div>
</body>
</html>
