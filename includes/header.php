<?php
/**
 * Cabecera común: <head>, barra lateral (sidebar) y barra superior.
 *
 * Variables que define cada página antes de incluirlo:
 *   $base       Ruta relativa a la raíz del proyecto ('' o '../../').
 *   $pageTitle  Título de la página.
 *   $activeMenu 'inicio' | 'tiendas' | 'titulos'
 */
$pageTitle  ??= 'Inicio';
$activeMenu ??= 'inicio';

$menu = [
    'inicio'  => ['Inicio',  'bi-speedometer2', $base . 'index.php'],
    'tiendas' => ['Tiendas', 'bi-shop',         $base . 'views/tiendas/index.php'],
    'titulos' => ['Títulos', 'bi-book',         $base . 'views/titulos/index.php'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · BookManager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e($base) ?>assets/css/style.css" rel="stylesheet">
    <link rel="icon" href="<?= e($base) ?>assets/img/favicon.svg" type="image/svg+xml">
</head>
<body>
<div class="app d-flex">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar d-flex flex-column flex-shrink-0">
        <a href="<?= e($base) ?>index.php" class="sidebar-brand d-flex align-items-center gap-2 text-decoration-none">
            <span class="brand-icon"><i class="bi bi-journal-bookmark-fill"></i></span>
            <span class="brand-text">BookManager</span>
        </a>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Gestión</div>

        <ul class="nav flex-column mb-auto">
            <?php foreach ($menu as $clave => [$texto, $icono, $url]): ?>
                <li class="nav-item">
                    <a href="<?= e($url) ?>"
                       class="nav-link<?= $activeMenu === $clave ? ' active' : '' ?>"
                       <?= $activeMenu === $clave ? 'aria-current="page"' : '' ?>>
                        <i class="bi <?= $icono ?>"></i>
                        <span><?= e($texto) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="sidebar-footer small">
            <i class="bi bi-database"></i> dblibreria
        </div>
    </aside>

    <!-- Contenido -->
    <div class="main flex-grow-1 d-flex flex-column min-vh-100">
        <nav class="topbar navbar bg-white shadow-sm px-3">
            <button class="btn btn-link text-secondary p-0 me-3" id="sidebarToggle" type="button" aria-label="Mostrar u ocultar menú">
                <i class="bi bi-list fs-4"></i>
            </button>
            <span class="navbar-text fw-semibold text-dark me-auto"><?= e($pageTitle) ?></span>
            <span class="navbar-text small text-secondary d-none d-sm-inline">
                <i class="bi bi-person-circle"></i> Administrador
            </span>
        </nav>

        <main class="content container-fluid py-4 px-3 px-lg-4 flex-grow-1">
            <?php foreach (get_flashes() as $f): ?>
                <div class="alert alert-<?= e($f['tipo']) ?> alert-dismissible fade show shadow-sm" role="alert">
                    <?= e($f['mensaje']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endforeach; ?>
