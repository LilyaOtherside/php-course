<?php

namespace App\Models;

use Core\Model;

class Category extends Model
{
    static public function getTableName(): string
    {
        return 'categories';
    }
}
