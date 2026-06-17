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
}
