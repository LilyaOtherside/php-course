<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('category', Category::class, 'category_id', 'id', false)]
#[Relation('recipes', Recipe::class, 'id', 'product_id', true)]
class Product extends Model
{
    static public function getTableName(): string
    {
        return 'products';
    }

    public function isActive(): bool
    {
        return $this->is_active ?? false;
    }
}
