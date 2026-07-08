<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('users', User::class, 'id', 'role_id', true)]
class Role extends Model
{
    static public function getTableName(): string
    {
        return 'roles';
    }
}
