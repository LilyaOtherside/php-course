<?php

namespace Core\Traits\Model;

/**
 * SQL Actions:
 * - create (create: bool | crateAndReturn: static (Model object))
 * - update
 * - delete
 */
trait Actions
{
    static public function createAndReturn(array $fields): static|null
    {
        return static::create($fields)
            ? static::find(db()->lastInsertId())
            : null;
    }

    /**
     * Role::create(['name' => 'admin']);
     * Product::create([...]);
     * @param array $fields
     * @return bool
     */
    static public function create(array $fields): bool
    {
        $params = static::prepareCreateParams($fields);
        // INSERT INTO roles (name) VALUES (:name)
        $query = db()->prepare("INSERT INTO " . static::getTableName() . " ($params[keys]) VALUES ($params[placeholders])");

        return $query->execute($fields);
    }

    static protected function prepareCreateParams(array $fields): array
    {
        $keys = array_keys($fields);
        $placeholders = preg_filter('/^/', ':', $keys);

        // (name, description, price) VALUES (:name, :description)
        return [
            'keys' => implode(', ', $keys),
            'placeholders' => implode(', ', $placeholders),
        ];
    }
}
