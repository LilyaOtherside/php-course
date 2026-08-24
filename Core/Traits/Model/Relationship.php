<?php

namespace Core\Traits\Model;

use Core\Attributes\Relation;
use Core\Model;
use ReflectionClass;

trait Relationship
{
    protected array $relations = [];

    protected function with(string ...$relations): static
    {
        $obj = static::query()?->exists('from') ? $this : static::select();
        $obj->relations = array_unique(array_merge($obj->relations, $relations));

        return $obj;
    }

    protected function getWithRelations(array $queryResult): array
    {
        $attributes = $this->reflectionAttributes($this);

        foreach ($this->relations as $relationName) {
            $relArr = explode('.', $relationName);
            $firstRelation = array_shift($relArr);
            $secondRelation = array_shift($relArr);

            $queryResult = $this->reflectRelation($attributes, $queryResult, $firstRelation);

            if ($secondRelation) {
                $this->assignSecondRelation($queryResult, $firstRelation, $secondRelation);
            }
        }

        return $queryResult;
    }

    private function assignSecondRelation(array &$queryResult, string $firstRelation, string $secondRelation): void
    {
        $allRelated = [];

        foreach ($queryResult as $object) {
            if (!empty($object->$firstRelation) && is_array($object->$firstRelation)) {
                array_push($allRelated, ...$object->$firstRelation);
            }
        }

        if (empty($allRelated)) {
            return;
        }

        $attributes = $this->reflectionAttributes(array_first($allRelated));
        $this->reflectRelation($attributes, $allRelated, $secondRelation);
    }

    private function reflectRelation(array $attributes, array $result, string $relationName): array
    {
        $relationAttribute = array_find(
            $attributes,
            fn ($attribute) => in_array($relationName, $attribute->getArguments(), true)
        );

        [$name, $class, $ownColumn, $bindColumn, $isCollection] = $relationAttribute->getArguments();

        return $this->loadRelation($result, $ownColumn, $bindColumn, $class, $relationName, $isCollection);
    }

    private function loadRelation(
        array $result,
        string $ownColumn,
        string $bindColumn,
        string $class,
        string $relationName,
        bool $isCollection
    ): array
    {
        $ids = array_map(fn ($item) => $item->$ownColumn, $result)
            |> array_unique(...)
            |> (fn ($ids) => array_filter($ids, fn ($v) => $v !== null))
            |> array_values(...);
        $isValid = !empty($ids) && is_array($ids) && array_all($ids, fn ($id) => !is_null($id));

        if ($isValid) {
            $obj = container()->make($class);
            $relations = $obj->where($bindColumn, 'IN', $ids)->get();

            if (!empty($relations)) {
                /**
                 * $result - Products
                 * $relations - Categories
                 * $relationName - category
                 * $bindColumn - id
                 * $ownColumn - category_id
                 * $isCollection - false
                 */
                $result = array_map(
                    function ($item) use ($relations, $relationName, $bindColumn, $ownColumn, $isCollection) {
                        $filter = fn ($r) => $r->$bindColumn === $item->$ownColumn;

                        $item->$relationName = $isCollection
                            ? array_values(array_filter($relations, $filter))
                            : array_find($relations, $filter);

                        return $item;
                    },
                    $result
                );
            }
        }

        return $result;
    }

    private function reflectionAttributes(Model $object): array
    {
        $reflection = new ReflectionClass($object);
        return $reflection->getAttributes(Relation::class);
    }
}
