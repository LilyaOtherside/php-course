<?php

namespace Core;

use Core\Traits\Model\Actions;
use Core\Traits\Model\Fetching;

abstract class Model
{
    use Actions, Fetching;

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
}
