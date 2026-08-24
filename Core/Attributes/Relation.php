<?php

namespace Core\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS|Attribute::IS_REPEATABLE)]
class Relation
{
    /**
     * @param string $name - Relation name (e.g. 'category'|'recipes')
     * @param string $model - Relation model (e.g. Category::class)
     * @param string $ownColumn - Own column (e.g. category_id)
     * @param string $bindColumn - Relation model column (e.g. id)
     * @param bool $isCollection - false => single object | true => array of objects
     */
    public function __construct(
        public string $name,
        public string $model,
        public string $ownColumn,
        public string $bindColumn,
        public bool $isCollection
    )
    {
    }
}
