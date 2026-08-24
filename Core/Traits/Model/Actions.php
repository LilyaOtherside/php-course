<?php

namespace Core\Traits\Model;

use PDO;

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

    // Product::delete(4);
    static public function delete(int $id): bool
    {
        return static::performDelete($id, static::find($id));
    }

    // $product->destroy();
    public function destroy(): bool
    {
        return static::performDelete($this->id, $this);
    }

    public function update(array $fields): bool
    {
        $placeholders = array_map(fn ($key) => "$key = :$key", array_keys($fields))
            |> (fn ($placeholders) => implode(', ', $placeholders));

        $query = db()->prepare("UPDATE " . static::getTableName() . " SET $placeholders WHERE id = :id");

        $fields['id'] = $this->id;
        $result = $query->execute($fields);

        if ($result) {
            static::fireModelEvent('updated', $this, static::find($this->id));
        }

        return $result;
    }

    public function updateAndReturn(array $fields): static|false
    {
        $this->update($fields);
        return static::find($this->id);
    }

    static protected function performDelete(int $id, ?self $model): bool
    {
        $query = db()->prepare("DELETE FROM " . static::getTableName() . " WHERE id = :id");
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $result = $query->execute();

        if ($result && $model) {
            static::fireModelEvent('deleted', $model);
        }

        return $result;
    }
}
