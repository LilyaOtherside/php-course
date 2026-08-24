<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    static public function getTableName(): string
    {
        return 'users';
    }
}
