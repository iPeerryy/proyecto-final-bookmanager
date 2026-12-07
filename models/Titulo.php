<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/CrudInterface.php';
require_once __DIR__ . '/Publicador.php';

/**
 * Modelo Titulo (libros): CRUD de la tabla `titulos`.
 *
 * Se relaciona con `publicadores` por id_pub. Para eso usa por composición
 * un objeto Publicador (carga el <select> y valida que la editorial exista).
 */
class Titulo extends Model implements CrudInterface
{
    /** Tipos sugeridos en el formulario (además de los que ya existen en la BD). */
    public const TIPOS_BASE = ['business', 'mod_cook', 'popular_comp', 'psychology', 'trad_cook', 'UNDECIDED'];

    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '0';

    private Publicador $publicador;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->publicador = new Publicador($db);
    }

    // ------------------------------------------------------------------
    // Lectura
    // ------------------------------------------------------------------

    public function getAll(string $buscar = ''): array
    {
        $sql = 'SELECT t.*, p.nombre_pub
                  FROM titulos t
                  LEFT JOIN publicadores p ON p.id_pub = t.id_pub';
        $params = [];

        if ($buscar !== '') {
            $sql .= ' WHERE t.id_titulo LIKE :b1 OR t.titulo LIKE :b2 OR t.tipo LIKE :b3 OR p.nombre_pub LIKE :b4';
            $like = '%' . $buscar . '%';
            $params = [':b1' => $like, ':b2' => $like, ':b3' => $like, ':b4' => $like];
        }

        $stmt = $this->db->prepare($sql . ' ORDER BY t.titulo');
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
               FROM titulos t
               LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              WHERE t.id_titulo = :id'
        );
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function exists(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** Suma de unidades vendidas de todos los títulos. */
    public function sumTotalVentas(): int
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(total_ventas), 0) FROM titulos');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** Editoriales para el <select> del formulario (reto de la Semana 2). */
    public function getPublicadores(): array
    {
        return $this->publicador->getAll();
    }

    /** Tipos existentes en la BD unidos a los tipos base, sin repetir. */
    public function getTipos(): array
    {
        $stmt = $this->db->prepare('SELECT DISTINCT tipo FROM titulos WHERE tipo <> \'\' ORDER BY tipo');
        $stmt->execute();
        $tipos = array_unique(array_merge(self::TIPOS_BASE, $stmt->fetchAll(PDO::FETCH_COLUMN)));
        sort($tipos, SORT_NATURAL | SORT_FLAG_CASE);

        return $tipos;
    }

    /** Cantidad de títulos por tipo (para el dashboard). */
    public function countPorTipo(): array
    {
        $stmt = $this->db->prepare(
            'SELECT tipo, COUNT(*) AS total FROM titulos GROUP BY tipo ORDER BY total DESC, tipo'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Los títulos más vendidos (para el dashboard). */
    public function getMasVendidos(int $limite = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.total_ventas, p.nombre_pub
               FROM titulos t
               LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              WHERE t.total_ventas IS NOT NULL
              ORDER BY t.total_ventas DESC
              LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Registros de otras tablas que apuntan a este título. */
    public function getRelacionados(string $id): array
    {
        return array_filter([
            'autores asignados' => $this->countReferences('titulo_autor', 'id_titulo', $id),
            'rangos de derechos' => $this->countReferences('derechos', 'id_titulo', $id),
            'detalles de venta' => $this->countReferences('detalle_venta', 'id_titulo', $id),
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
            'INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)'
        );

        return $stmt->execute($this->toParams());
    }

    public function update(string $id, array $datos): bool
    {
        $this->resetErrors();

        if (!$this->exists($id)) {
            $this->addError('id_titulo', 'El título que intentas editar no existe.');
            return false;
        }

        $datos['id_titulo'] = $id; // la clave primaria no se modifica
        $this->fill($datos);

        if (!$this->validate(false)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE titulos SET
                titulo       = :titulo,
                tipo         = :tipo,
                id_pub       = :id_pub,
                precio       = :precio,
                avance       = :avance,
                total_ventas = :total_ventas,
                notas        = :notas,
                fecha_pub    = :fecha_pub,
                contrato     = :contrato
             WHERE id_titulo = :id_titulo'
        );

        return $stmt->execute($this->toParams());
    }

    public function delete(string $id): bool
    {
        $this->resetErrors();

        if (!$this->exists($id)) {
            $this->addError('id_titulo', 'El título no existe o ya fue eliminado.');
            return false;
        }

        if ($this->getRelacionados($id) !== []) {
            $this->addError('id_titulo', 'No se puede eliminar: el título tiene autores, derechos o ventas asociadas.');
            return false;
        }

        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    // ------------------------------------------------------------------
    // Lógica interna: asignación y validación
    // ------------------------------------------------------------------

    private function fill(array $datos): void
    {
        $this->id_titulo    = strtoupper(self::clean($datos['id_titulo'] ?? ''));
        $this->titulo       = self::clean($datos['titulo'] ?? '');
        $this->tipo         = self::clean($datos['tipo'] ?? '');
        $this->id_pub       = self::clean($datos['id_pub'] ?? '');
        $this->notas        = self::clean($datos['notas'] ?? '');
        $this->contrato     = !empty($datos['contrato']) ? '1' : '0';

        $this->precio       = $this->parseNumero($datos['precio'] ?? '', 'precio', 'El precio');
        $this->avance       = $this->parseNumero($datos['avance'] ?? '', 'avance', 'El avance');
        $ventas             = $this->parseNumero($datos['total_ventas'] ?? '', 'total_ventas', 'El total de ventas', true);
        $this->total_ventas = $ventas === null ? null : (int) $ventas;

        $this->fecha_pub    = $this->parseFecha(self::clean($datos['fecha_pub'] ?? ''));
    }

    /**
     * Convierte un campo numérico opcional. Vacío => null (la columna admite NULL).
     * Registra error si no es un número o si es negativo.
     */
    private function parseNumero(mixed $valor, string $campo, string $etiqueta, bool $entero = false): ?float
    {
        $valor = str_replace(',', '.', self::clean($valor));

        if ($valor === '') {
            return null;
        }

        if (!is_numeric($valor) || ($entero && !ctype_digit(ltrim($valor, '-')))) {
            $this->addError($campo, $etiqueta . ($entero ? ' debe ser un número entero.' : ' debe ser un número.'));
            return null;
        }

        $numero = (float) $valor;
        if ($numero < 0) {
            $this->addError($campo, $etiqueta . ' no puede ser negativo.');
            return null;
        }

        return $numero;
    }

    /** Recibe 'YYYY-MM-DD' (input type="date") y devuelve un DATETIME. */
    private function parseFecha(string $valor): string
    {
        if ($valor === '') {
            $this->addError('fecha_pub', 'La fecha de publicación es obligatoria.');
            return '';
        }

        $fecha = DateTime::createFromFormat('!Y-m-d', $valor);
        if ($fecha === false || $fecha->format('Y-m-d') !== $valor) {
            $this->addError('fecha_pub', 'La fecha de publicación no es válida.');
            return '';
        }

        return $fecha->format('Y-m-d') . ' 12:00:00';
    }

    private function validate(bool $esNuevo): bool
    {
        if ($this->id_titulo === '') {
            $this->addError('id_titulo', 'El código del título es obligatorio.');
        } elseif (!preg_match('/^[A-Z]{2}\d{4}$/', $this->id_titulo)) {
            $this->addError('id_titulo', 'El código debe tener 2 letras y 4 dígitos (ej. BU1032).');
        } elseif ($esNuevo && $this->exists($this->id_titulo)) {
            $this->addError('id_titulo', "Ya existe un título con el código {$this->id_titulo}.");
        }

        if ($this->titulo === '') {
            $this->addError('titulo', 'El título no puede estar vacío.');
        } elseif (self::len($this->titulo) > 60) {
            $this->addError('titulo', 'El título admite como máximo 60 caracteres.');
        }

        if ($this->tipo === '') {
            $this->addError('tipo', 'El tipo es obligatorio.');
        } elseif (self::len($this->tipo) > 15) {
            $this->addError('tipo', 'El tipo admite como máximo 15 caracteres.');
        }

        if ($this->id_pub === '') {
            $this->addError('id_pub', 'Selecciona una editorial.');
        } elseif (!$this->publicador->exists($this->id_pub)) {
            $this->addError('id_pub', 'La editorial seleccionada no existe.');
        }

        if (self::len($this->notas) > 255) {
            $this->addError('notas', 'Las notas admiten como máximo 255 caracteres.');
        }

        return !$this->hasErrors();
    }

    private function toParams(): array
    {
        return [
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
        ];
    }

    // ------------------------------------------------------------------
    // Getters
    // ------------------------------------------------------------------

    public function getIdTitulo(): string    { return $this->id_titulo; }
    public function getTitulo(): string      { return $this->titulo; }
    public function getTipo(): string        { return $this->tipo; }
    public function getIdPub(): string       { return $this->id_pub; }
    public function getPrecio(): ?float      { return $this->precio; }
    public function getAvance(): ?float      { return $this->avance; }
    public function getTotalVentas(): ?int   { return $this->total_ventas; }
    public function getNotas(): string       { return $this->notas; }
    public function getFechaPub(): string    { return $this->fecha_pub; }
    public function getContrato(): string    { return $this->contrato; }
}
