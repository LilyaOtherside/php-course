<?php

namespace App\Models;

use Core\Model;

class Product extends Model
{
    static public function getTableName(): string
    {
        return 'products';
    }
}
