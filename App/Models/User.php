<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('role', Role::class, 'role_id', 'id', false)]
class User extends Model
{
    static public function getTableName(): string
    {
        return 'users';
    }
}
