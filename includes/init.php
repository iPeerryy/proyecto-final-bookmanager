<?php
declare(strict_types=1);

/**
 * Arranque común de todas las páginas.
 *
 * Antes de incluir este archivo, cada página define:
 *   $base = '../../';  // ruta relativa hasta la raíz del proyecto (para enlaces y CSS)
 *
 * Al terminar quedan disponibles: la sesión, los helpers, las clases de
 * modelos y la variable $db (instancia de PDO).
 */

$base ??= '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Rutas absolutas con __DIR__: funcionan igual en XAMPP y en InfinityFree.
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';
require_once __DIR__ . '/../models/Publicador.php';

$database = new Database();

// Cualquier excepción no prevista muestra una página amigable en lugar de un "Fatal error".
set_exception_handler(function (Throwable $ex) use ($database): void {
    error_log((string) $ex);
    if (!headers_sent()) {
        http_response_code(500);
    }
    $detalle = $database->isDebug() ? $ex->getMessage() : null;
    $titulo  = 'Ocurrió un error inesperado';
    $mensaje = 'No se pudo completar la operación. Vuelve atrás e inténtalo de nuevo.';
    require __DIR__ . '/db_error.php';
});

try {
    $db = $database->getConnection();
} catch (PDOException $ex) {
    http_response_code(500);
    $detalle = $database->isDebug() ? $ex->getMessage() : null;
    require __DIR__ . '/db_error.php';
    exit;
}
