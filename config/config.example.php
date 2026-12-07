<?php
/**
 * Plantilla de configuración.
 *
 * 1. Copia este archivo como "config.php" en esta misma carpeta.
 * 2. Rellena las credenciales de tu entorno (local o InfinityFree).
 *
 * config.php está en .gitignore: tus contraseñas reales nunca se suben a GitHub.
 */
return [
    // --- Local (XAMPP) ---
    'host'    => 'localhost',
    'dbname'  => 'dblibreria',
    'user'    => 'root',
    'pass'    => '',

    // --- InfinityFree (ejemplo; usa los datos de tu panel "MySQL Databases") ---
    // 'host'   => 'sql123.infinityfree.com',
    // 'dbname' => 'if0_12345678_dblibreria',
    // 'user'   => 'if0_12345678',
    // 'pass'   => 'tu_contraseña_de_vPanel',

    'charset' => 'utf8mb4',

    // true: muestra el detalle de los errores de BD (solo en local).
    // En el servidor público déjalo en false.
    'debug'   => true,
];
