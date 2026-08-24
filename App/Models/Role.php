<?php

namespace App\Models;

use Core\Model;

class Role extends Model
{
    static public function getTableName(): string
    {
        return 'roles';
    }
}
