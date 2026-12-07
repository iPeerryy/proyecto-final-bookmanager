<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/CrudInterface.php';

/**
 * Modelo Tienda: CRUD de la tabla `tiendas`.
 *
 * Las columnas de la tabla son propiedades privadas. Solo se llenan a través
 * de fill() y se leen con getters, de modo que todo dato pasa por la
 * validación antes de llegar a la base de datos.
 */
class Tienda extends Model implements CrudInterface
{
    /** Términos de pago sugeridos en el formulario. */
    public const TERMINOS = ['Net 30', 'Net 60', 'Net 90', 'ON inv'];

    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    // ------------------------------------------------------------------
    // Lectura
    // ------------------------------------------------------------------

    public function getAll(string $buscar = ''): array
    {
        $sql = 'SELECT * FROM tiendas';
        $params = [];

        if ($buscar !== '') {
            // Con sentencias preparadas nativas cada marcador se usa una sola vez.
            $sql .= ' WHERE id_tienda LIKE :b1 OR nombre_tienda LIKE :b2 OR ciudad LIKE :b3 OR estado LIKE :b4';
            $like = '%' . $buscar . '%';
            $params = [':b1' => $like, ':b2' => $like, ':b3' => $like, ':b4' => $like];
        }

        $stmt = $this->db->prepare($sql . ' ORDER BY nombre_tienda');
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function exists(string $id): bool
    {
        return $this->getById($id) !== null;
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** Registros de otras tablas que apuntan a esta tienda. */
    public function getRelacionados(string $id): array
    {
        return array_filter([
            'órdenes de venta'   => $this->countReferences('ventas', 'id_tienda', $id),
            'detalles de venta'  => $this->countReferences('detalle_venta', 'id_tienda', $id),
            'descuentos'         => $this->countReferences('descuento', 'id_tienda', $id),
        ]);
    }

    // ------------------------------------------------------------------
    // Escritura
    // ------------------------------------------------------------------

    public function create(array $datos): bool
    {
        $this->resetErrors();
        $this->fill($datos);

        if (!$this->validate(true)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES
                (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)'
        );

        return $stmt->execute($this->toParams());
    }

    public function update(string $id, array $datos): bool
    {
        $this->resetErrors();

        if (!$this->exists($id)) {
            $this->addError('id_tienda', 'La tienda que intentas editar no existe.');
            return false;
        }

        // La clave primaria no se modifica: se toma de la URL, no del formulario.
        $datos['id_tienda'] = $id;
        $this->fill($datos);

        if (!$this->validate(false)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE tiendas SET
                nombre_tienda = :nombre_tienda,
                direcc_tienda = :direcc_tienda,
                ciudad        = :ciudad,
                estado        = :estado,
                pais          = :pais,
                cod_postal    = :cod_postal,
                terminos      = :terminos
             WHERE id_tienda = :id_tienda'
        );

        return $stmt->execute($this->toParams());
    }

    public function delete(string $id): bool
    {
        $this->resetErrors();

        if (!$this->exists($id)) {
            $this->addError('id_tienda', 'La tienda no existe o ya fue eliminada.');
            return false;
        }

        if ($this->getRelacionados($id) !== []) {
            $this->addError('id_tienda', 'No se puede eliminar: la tienda tiene ventas o descuentos asociados.');
            return false;
        }

        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    // ------------------------------------------------------------------
    // Lógica interna: asignación y validación
    // ------------------------------------------------------------------

    /** Asigna los datos del formulario a las propiedades privadas (normalizados). */
    private function fill(array $datos): void
    {
        $this->id_tienda     = self::clean($datos['id_tienda'] ?? '');
        $this->nombre_tienda = self::clean($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = self::clean($datos['direcc_tienda'] ?? '');
        $this->ciudad        = self::clean($datos['ciudad'] ?? '');
        $this->estado        = strtoupper(self::clean($datos['estado'] ?? ''));
        $this->pais          = strtoupper(self::clean($datos['pais'] ?? ''));
        $this->cod_postal    = self::clean($datos['cod_postal'] ?? '');
        $this->terminos      = self::clean($datos['terminos'] ?? '');
    }

    private function validate(bool $esNueva): bool
    {
        // ID: obligatorio, 1-4 dígitos, único al crear.
        if ($this->id_tienda === '') {
            $this->addError('id_tienda', 'El ID de la tienda es obligatorio.');
        } elseif (!preg_match('/^\d{1,4}$/', $this->id_tienda)) {
            $this->addError('id_tienda', 'El ID debe tener entre 1 y 4 dígitos numéricos.');
        } elseif ($esNueva && $this->exists($this->id_tienda)) {
            $this->addError('id_tienda', "Ya existe una tienda con el ID {$this->id_tienda}.");
        }

        if ($this->nombre_tienda === '') {
            $this->addError('nombre_tienda', 'El nombre de la tienda no puede estar vacío.');
        } elseif (self::len($this->nombre_tienda) > 40) {
            $this->addError('nombre_tienda', 'El nombre admite como máximo 40 caracteres.');
        }

        if ($this->direcc_tienda === '') {
            $this->addError('direcc_tienda', 'La dirección es obligatoria.');
        } elseif (self::len($this->direcc_tienda) > 40) {
            $this->addError('direcc_tienda', 'La dirección admite como máximo 40 caracteres.');
        }

        if ($this->ciudad === '') {
            $this->addError('ciudad', 'La ciudad es obligatoria.');
        } elseif (self::len($this->ciudad) > 15) {
            $this->addError('ciudad', 'La ciudad admite como máximo 15 caracteres.');
        }

        if ($this->estado !== '' && !preg_match('/^[A-Z]{2}$/', $this->estado)) {
            $this->addError('estado', 'El estado debe ser un código de 2 letras (ej. CA).');
        }

        if ($this->pais !== '' && !preg_match('/^[A-Z]{2,3}$/', $this->pais)) {
            $this->addError('pais', 'El país debe ser un código de 2 o 3 letras (ej. USA).');
        }

        if ($this->cod_postal !== '' && !preg_match('/^\d{1,5}$/', $this->cod_postal)) {
            $this->addError('cod_postal', 'El código postal debe tener hasta 5 dígitos.');
        }

        if (self::len($this->terminos) > 6) {
            $this->addError('terminos', 'Los términos admiten como máximo 6 caracteres (ej. Net 30).');
        }

        return !$this->hasErrors();
    }

    /** Parámetros con nombre para las sentencias preparadas. */
    private function toParams(): array
    {
        return [
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ];
    }

    // ------------------------------------------------------------------
    // Getters (acceso de solo lectura a las propiedades privadas)
    // ------------------------------------------------------------------

    public function getIdTienda(): string     { return $this->id_tienda; }
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function getDireccTienda(): string { return $this->direcc_tienda; }
    public function getCiudad(): string       { return $this->ciudad; }
    public function getEstado(): string       { return $this->estado; }
    public function getPais(): string         { return $this->pais; }
    public function getCodPostal(): string    { return $this->cod_postal; }
    public function getTerminos(): string     { return $this->terminos; }
}
