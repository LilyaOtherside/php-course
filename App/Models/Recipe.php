<?php

namespace App\Models;

use Core\Model;

class Recipe extends Model
{
    static public function getTableName(): string
    {
        return 'recipes';
    }
}
