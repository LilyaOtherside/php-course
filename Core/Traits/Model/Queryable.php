<?php

namespace Core\Traits\Model;

use BadMethodCallException;
use Core\Query;

trait Queryable
{
    static protected ?Query $query = null;

    static protected array $allowedMethods = [
        'where',
        'with'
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

    static protected function reset(): void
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

        $obj = new static;

        return $obj;
    }

    public function get(): array
    {
        $sql = static::query()?->get();
        $bindings = static::query()?->getBindings();

        $query = db()->prepare($sql);
        $query->execute($bindings);
        $result = $query->fetchAll(\PDO::FETCH_CLASS, static::class);

        logger(
            'Model ['. static::class . ']: ' . $this->toSql(),
            sql: true
        );

        static::reset();

        return !empty($this->relations) ? $this->getWithRelations($result) : $result;
    }

    public function exists(): bool
    {
        return !empty($this->get());
    }

    public function toSql(): string
    {
        return static::query()?->get();
    }
}
