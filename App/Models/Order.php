<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('user', User::class, 'user_id', 'id', false)]
#[Relation('details', OrderProduct::class, 'id', 'order_id', true)]
class Order extends Model
{
    static public function getTableName(): string
    {
        return 'orders';
    }
}
