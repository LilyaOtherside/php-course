<?php

namespace Core;

use Core\Traits\Model\Actions;
use Core\Traits\Model\Fetching;
use Core\Traits\Model\Observable;
use Core\Traits\Model\Queryable;
use Core\Traits\Model\Relationship;

abstract class Model
{
    use Queryable, Actions, Fetching, Relationship, Observable;

    protected ?int $id = null;

    protected array $attributes = [];

    abstract static public function getTableName(): string;

    public function __get(string $name): mixed
    {
        return $name === 'id' ? $this->id : $this->attributes[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->$name) || isset($this->attributes[$name]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            ...$this->attributes,
        ];
    }
}
