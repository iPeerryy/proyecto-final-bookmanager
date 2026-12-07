<?php
declare(strict_types=1);

/**
 * Clase Database
 *
 * Encapsula la conexión a MySQL mediante PDO. Las credenciales se leen de
 * config/config.php (o de config.example.php si aún no existe) y se guardan
 * en propiedades privadas: nadie fuera de la clase puede leerlas ni cambiarlas.
 */
class Database
{
    private string $host;
    private string $dbname;
    private string $user;
    private string $pass;
    private string $charset;
    private bool $debug;

    /** Conexión reutilizable (se crea una sola vez por petición). */
    private ?PDO $connection = null;

    public function __construct(?array $config = null)
    {
        $config ??= self::loadConfig();

        $this->host    = (string) ($config['host'] ?? 'localhost');
        $this->dbname  = (string) ($config['dbname'] ?? 'dblibreria');
        $this->user    = (string) ($config['user'] ?? 'root');
        $this->pass    = (string) ($config['pass'] ?? '');
        $this->charset = (string) ($config['charset'] ?? 'utf8mb4');
        $this->debug   = (bool) ($config['debug'] ?? false);
    }

    /**
     * Devuelve la instancia de PDO, creándola la primera vez.
     *
     * @throws PDOException si no se puede conectar.
     */
    public function getConnection(): PDO
    {
        if ($this->connection === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

            $this->connection = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errores como excepciones
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // arrays asociativos
                PDO::ATTR_EMULATE_PREPARES   => false,                  // sentencias preparadas reales
            ]);
        }

        return $this->connection;
    }

    public function isDebug(): bool
    {
        return $this->debug;
    }

    /** Lee config.php; si no existe usa la plantilla (valores locales por defecto). */
    private static function loadConfig(): array
    {
        $file = __DIR__ . '/config.php';
        if (!is_file($file)) {
            $file = __DIR__ . '/config.example.php';
        }

        $config = require $file;

        return is_array($config) ? $config : [];
    }
}
