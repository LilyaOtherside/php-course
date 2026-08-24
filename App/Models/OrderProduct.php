<?php

namespace App\Models;

use Core\Model;

class OrderProduct extends Model
{
    static public function getTableName(): string
    {
        return 'order_product';
    }
}
