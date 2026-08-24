<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('recipes', Recipe::class, 'id', 'ingredient_id', true)]
class Ingredient extends Model
{
    static public function getTableName(): string
    {
        return 'ingredients';
    }
}
