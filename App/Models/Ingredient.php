<?php

namespace App\Models;

use Core\Model;

class Ingredient extends Model
{
    static public function getTableName(): string
    {
        return 'ingredients';
    }
}
