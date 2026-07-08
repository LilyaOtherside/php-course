<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('products', Product::class, 'id', 'category_id', true)]
class Category extends Model
{
    static public function getTableName(): string
    {
        return 'categories';
    }
}
