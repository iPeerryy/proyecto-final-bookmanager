<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

/**
 * Modelo Publicador (editoriales).
 * Solo lectura: se usa para llenar el <select> de editoriales en Títulos
 * y para validar que la editorial elegida exista.
 */
class Publicador extends Model
{
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_pub, nombre_pub, ciudad, estado FROM publicadores ORDER BY nombre_pub'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function exists(string $idPub): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $idPub]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}
