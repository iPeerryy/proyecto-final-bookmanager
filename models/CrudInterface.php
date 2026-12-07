<?php
declare(strict_types=1);

/**
 * Contrato que cumplen todos los modelos con CRUD completo.
 * Obliga a que Tienda y Titulo expongan exactamente las mismas operaciones.
 */
interface CrudInterface
{
    /** Lista registros; $buscar filtra por texto (opcional). */
    public function getAll(string $buscar = ''): array;

    /** Devuelve un registro o null si no existe. */
    public function getById(string $id): ?array;

    /** Inserta un registro. Devuelve false si la validación falla (ver getErrors()). */
    public function create(array $datos): bool;

    /** Actualiza un registro. Devuelve false si la validación falla (ver getErrors()). */
    public function update(string $id, array $datos): bool;

    /** Elimina un registro. Devuelve false si no se pudo (ver getErrors()). */
    public function delete(string $id): bool;
}
