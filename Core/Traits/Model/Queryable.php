<?php

namespace Core\Traits\Model;

use BadMethodCallException;
use Core\Model;
use Core\Query;
use Exception;
use PDO;

trait Queryable
{
    static protected ?Query $query = null;

    static protected array $allowedMethods = [
        'where',
        'with',
        'join', // ::join | ->join
        'leftJoin',
        'rightJoin',
        'orderBy',
    ];

    public function __call(string $name, array $arguments)
    {
        if (in_array($name, static::$allowedMethods)) {
            return call_user_func_array([$this, $name], $arguments);
        }

        throw new BadMethodCallException("Call to undefined method " . __CLASS__ . "::$name()");
    }

    public static function __callStatic(string $name, array $arguments)
    {
        if (in_array($name, static::$allowedMethods)) {
            return call_user_func_array([new static, $name], $arguments);
        }

        throw new BadMethodCallException("Call to undefined method " . __CLASS__ . "::$name()");
    }

    static public function reset(): void
    {
        static::$query = new Query();
    }

    static protected function query(): ?Query
    {
        return static::$query;
    }

    // Product::select('name', 'price')->where()
    static public function select(string ...$columns): static
    {
        // reset
        static::reset();

        foreach ($columns as $column) {
            static::query()?->set('select', $column);
        }

        static::query()?->set('from', static::getTableName());

        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
        $callerClass = $trace[1]['class'] ?? null;

        if ($callerClass && $callerClass !== Model::class) {
            static::query()?->setExternalSelect(true);
        }

        $obj = new static;

        return $obj;
    }

    public function get(bool $arrayFormat = false): array
    {
        $sql = static::query()?->get();
        $bindings = static::query()?->getBindings();

        $query = db()->prepare($sql);
        $query->execute($bindings);
        $result = $arrayFormat
            ? $query->fetchAll(PDO::FETCH_ASSOC)
            : $query->fetchAll(PDO::FETCH_CLASS, static::class);

        logger(
            'Model ['. static::class . ']: ' . $this->toSql(),
            sql: true
        );

        static::reset();

        if ($arrayFormat) {
            return $result;
        }

        return !empty($this->relations) ? $this->getWithRelations($result) : $result;
    }

    public function pluck(string $column): array
    {
        $result = $this->get();

        return !empty($result)
            ? array_map(fn ($item) => $item->$column, $result)
            : [];
    }

    public function exists(): bool
    {
        return !empty($this->get());
    }

    public function toSql(): string
    {
        $result = static::query()?->get();

        static::reset();

        return $result;
    }

    public function getQueryObject(): Query
    {
        return static::query();
    }

    public function paginate(int $perPage = 10, int $page = 1): array
    {
        $obj = static::query()?->exists('from') ? $this : static::select();

        $currentPage = $page - 1;

        $innerSql = static::query()?->get();
        $bindings = static::query()?->getBindings();
        $queryCount = "SELECT COUNT(*) as pagination_total FROM ($innerSql) tmpr";

        static::query()?->set('limit', (string) $perPage);
        static::query()?->set('offset', (string) $currentPage * $perPage);

        $countResult = db()->prepare($queryCount);
        $countResult->execute($bindings);
        $total = $countResult->fetch()['pagination_total'] ?? 0;
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;

        return [
            'rows' => $obj->get(),
            'meta' => [
                'total' => $total,
                'current_page' => $page,
                'per_page' => $perPage,
                'total_pages' => $totalPages,
                'next_page' => $page < $totalPages ? $page + 1 : null,
                'prev_page' => $currentPage > 0 ? $page - 1 : null,
            ]
        ];
    }

    public function first(): static|null
    {
        if (!static::query()) {
            throw new Exception('Query is empty');
        }

        $result = $this->get();
        return !empty($result) ? $result[0] : null;
    }

    protected function orderBy(array $columns): static
    {
        $obj = static::query()?->exists('from') ? $this : static::select();

        $columns = array_map(
            fn ($key, $order) => "$key $order",
            array_keys($columns),
            array_values($columns)
        );

        foreach ($columns as $column) {
            static::query()?->set('order', $column);
        }

        return $obj;
    }
}
