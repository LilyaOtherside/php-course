<?php

namespace Core\Traits\Model;

use Exception;

trait Fetching
{
    /**
     * Category::findBy('name', 'coffee'); -> obj Category | false
     * @param string $column
     * @param mixed $value
     * @return false|static
     * @throws \Exception
     */
    static public function findBy(string $column, mixed $value): static|false
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_.]*$/', $column)) {
            throw new Exception("Invalid column name: $column");
        }

        $query = db()->prepare("SELECT * FROM ". static::getTableName() ." WHERE {$column} = :value");
        $query->bindValue('value', $value);
        $query->execute();


        logger(
            'Model ['. static::class . ']: ' . $query->queryString,
            sql: true
        );

        // $obj->name = $arr['name'] => $attributes['name'] = $arr['name']
        return $query->fetchObject(static::class);
    }

    /**
     * Category::find(4);
     * @param int|string|float $id
     * @return false|static
     * @throws \Exception
     */
    static public function find(int|string|float $id): static|false
    {
        if (!is_numeric($id)) {
            throw new Exception("'id' should be a numeric value");
        }

        return static::findBy('id', $id);
    }

    static public function findWithRelations(int|string|float $id, array $relations): static|null
    {
        return (new static)->where('id', '=', $id)
            ->with(...$relations)
            ->first();
    }

    static public function all(): array
    {
        return static::select()->get();
    }

    public function and(string $column, string $op, mixed $value): static
    {
        $whereExists = static::query()?->exists('where');

        static::query()?->set('where', $whereExists ? 'AND' : 'WHERE');
        return $this->where($column, $op, $value);
    }

    public function or(string $column, string $op, mixed $value): static
    {
        $whereExists = static::query()?->exists('where');

        static::query()?->set('where', $whereExists ? 'OR' : 'WHERE');
        return $this->where($column, $op, $value);
    }

    public function groupBy(string ...$columns): static
    {
        foreach ($columns as $column) {
            static::query()?->set('group', $column);
        }

        return $this;
    }

    public function having(string $condition): static
    {
        static::query()?->set('having', $condition);
        return $this;
    }

    /**
     * Product::where()->....
     * Product::select()->where()...
     * @param string $column
     * @param string $op
     * @param mixed $value
     * @return $this
     */
    protected function where(string $column, string $op, mixed $value): static
    {
        $obj = static::query()?->exists('from') ? $this : static::select();

        if (!static::query()?->exists('where')) {
            static::query()?->set('where', 'WHERE');
        }

        static::query()?->set('where', $this->buildCondition($column, $op, $value));

        return $obj;
    }

    protected function join(string $table, string $type = 'INNER', string ...$conditions): static
    {
        $obj = static::query()?->exists('from') ? $this : static::select();

        if ($type !== 'INNER') {
            static::query()?->set('join', $type);
        }

        static::query()?->set('join', "JOIN $table ON " . implode(' ', $conditions));
        return $obj;
    }

    protected function leftJoin(string $table, string ...$conditions): static
    {
        $obj = static::query()?->exists('from') ? $this : static::select();

        return $obj->join($table, 'LEFT', ...$conditions);
    }

    protected function rightJoin(string $table, string ...$conditions): static
    {
        $obj = static::query()?->exists('from') ? $this : static::select();

        return $obj->join($table, 'RIGHT', ...$conditions);
    }

    private function buildCondition(string $column, string $op, mixed $value): string
    {
        if (is_null($value)) {
            return "$column IS NULL";
        }

        if (is_bool($value)) {
            return "$column $op " . ($value ? 'TRUE' : 'FALSE');
        }

        if (in_array(strtolower($op), ['in', 'not in']) && is_array($value)) {
            $placeholder = [];

            foreach ($value as $item) {
                $key = static::query()?->nextPlaceholder('in');
                static::query()?->addBinding($key, $item);
                $placeholder[] = ":$key";
            }
            return "$column IN (" . implode(', ', $placeholder) . ")";
        }

        $key = static::query()?->nextPlaceholder('w');
        static::query()?->addBinding($key, $value);
        return "$column $op :$key";
    }
}
