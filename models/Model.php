<?php
declare(strict_types=1);

/**
 * Clase base abstracta de todos los modelos.
 *
 * Centraliza lo que comparten: la conexión PDO (inyectada por el constructor)
 * y el manejo de errores de validación. No se puede instanciar directamente.
 */
abstract class Model
{
    protected PDO $db;

    /** Errores de validación: ['campo' => 'mensaje'] */
    private array $errors = [];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }

    protected function addError(string $campo, string $mensaje): void
    {
        // Conserva el primer error de cada campo (el más relevante).
        $this->errors[$campo] ??= $mensaje;
    }

    protected function resetErrors(): void
    {
        $this->errors = [];
    }

    /** Normaliza un valor recibido de un formulario. */
    protected static function clean(mixed $valor): string
    {
        if (!is_scalar($valor)) {
            return ''; // descarta arrays u objetos enviados a mano en el POST
        }
        $texto = trim((string) $valor);

        // Texto con codificación inválida: se descarta para no romper el INSERT.
        return mb_check_encoding($texto, 'UTF-8') ? $texto : '';
    }

    /** Longitud en caracteres (soporta acentos y ñ). */
    protected static function len(string $valor): int
    {
        return mb_strlen($valor, 'UTF-8');
    }

    /**
     * Cuenta filas de otra tabla que hacen referencia a un id.
     * Se usa para evitar borrar registros con datos relacionados.
     *
     * $tabla y $columna son SIEMPRE constantes escritas en el código (nunca
     * vienen del usuario); el valor sí va como parámetro preparado.
     * Si la tabla no existe en el servidor (importación parcial) devuelve 0.
     */
    protected function countReferences(string $tabla, string $columna, string $valor): int
    {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM `$tabla` WHERE `$columna` = :valor");
            $stmt->execute([':valor' => $valor]);

            return (int) $stmt->fetchColumn();
        } catch (PDOException) {
            return 0;
        }
    }
}
