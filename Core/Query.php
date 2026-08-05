<?php

namespace Core;

use Exception;

/**
 * SELECT [columns|*]
 * FROM table_name
 * [
 * JOIN ...
 * WHERE ... AND .... OR ...
 * GROUP BY ...
 * HAVING ...
 * ORDER ... DESC|ASC
 * LIMIT ...
 * OFFSET ...
 * ]
 */

class Query
{
    protected ?array $select = [];
    protected bool $isExternalSelect = false;
    protected ?array $from = null;
    protected array $join = [];
    protected array $where = [];
    protected array $group = [];
    protected array $having = [];
    protected array $order = [];
    protected array $limit = [];
    protected array $offset = [];

    protected array $bindings = [];
    protected int $bindingCounter = 0;

    public function addBinding(string $key, $value): void
    {
        $this->bindings[$key] = $value;
    }

    public function nextPlaceholder(string $prefix = 'b'): string
    {
        return $prefix . '_' . ($this->bindingCounter++);
    }

    public function getBindings(): array
    {
        return $this->bindings;
    }

    public function set(string $key, string $value): void
    {
        if (!property_exists($this, $key)) {
            throw new Exception("Property {$key} does not exist");
        }

        $this->$key[] = $value;
    }

    public function get(): string
    {
        if (is_null($this->from)) {
            throw new Exception("[From] parameter is required");
        }

        $query = [];
        $query[] = 'SELECT ' . (!empty($this->select) && $this->isExternalSelect ? implode(', ', $this->select) : '*');
        $query[] = 'FROM ' . implode(', ', array_unique($this->from));
        $query[] = implode(' ', $this->join);
        $query[] = implode(' ', $this->where);

        if (!empty($this->group)) {
            $query[] = 'GROUP BY ' . implode(', ', $this->group);

            if (!empty($this->having)) {
                $query[] = 'HAVING ' . implode(' ', $this->having);
            }
        }

        $query[] = !empty($this->order) ? 'ORDER BY ' . implode(', ', $this->order) : '';
        $query[] = !empty($this->limit) ? 'LIMIT ' . implode(', ', $this->limit) : '';
        $query[] = !empty($this->limit) && !empty($this->offset) ? 'OFFSET ' . implode(', ', $this->offset) : '';

        return trim(implode(' ', $query), ' ');
    }

    public function exists(string $key): bool
    {
        if (!property_exists($this, $key)) {
            throw new Exception("Property {$key} does not exist");
        }

        return !empty($this->$key);
    }

    public function setExternalSelect(bool $value): void
    {
        $this->isExternalSelect = $value;
    }
}
