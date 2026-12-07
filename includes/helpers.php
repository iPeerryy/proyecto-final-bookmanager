<?php
declare(strict_types=1);

/**
 * Funciones auxiliares de las vistas: escape de HTML, redirecciones,
 * mensajes flash y protección CSRF para los formularios.
 */

/** Escapa texto para imprimirlo en HTML de forma segura (evita XSS). */
function e(mixed $valor): string
{
    if (!is_scalar($valor)) {
        return '';
    }

    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirige y termina la ejecución. */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Guarda un mensaje para mostrarlo en la siguiente página (tras una redirección). */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/** Devuelve y borra los mensajes flash pendientes. */
function get_flashes(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $mensajes;
}

/** Token CSRF de la sesión (se genera una vez). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Campo oculto con el token, para incluir en cada <form method="post">. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Comprueba el token recibido por POST. */
function csrf_valid(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token) && hash_equals(csrf_token(), $token);
}

/** Clase CSS "is-invalid" de Bootstrap si el campo tiene error. */
function invalid_class(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' is-invalid' : '';
}

/** Mensaje de error de Bootstrap bajo un campo. */
function field_error(array $errores, string $campo): string
{
    return isset($errores[$campo])
        ? '<div class="invalid-feedback">' . e($errores[$campo]) . '</div>'
        : '';
}

/** Formatea un importe o devuelve un guion si es NULL. */
function money(mixed $valor): string
{
    return $valor === null || $valor === '' ? '—' : '$' . number_format((float) $valor, 2);
}

/** Formatea un entero o devuelve un guion si es NULL. */
function number(mixed $valor): string
{
    return $valor === null || $valor === '' ? '—' : number_format((int) $valor);
}

/** Lee un parámetro GET como texto plano. */
function query_param(string $nombre): string
{
    $valor = $_GET[$nombre] ?? '';

    return is_string($valor) ? trim($valor) : '';
}
