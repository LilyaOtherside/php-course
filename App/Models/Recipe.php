<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('product', Product::class, 'product_id', 'id', false)]
#[Relation('ingredient', Ingredient::class, 'ingredient_id', 'id', false)]
class Recipe extends Model
{
    static public function getTableName(): string
    {
        return 'recipes';
    }
}
