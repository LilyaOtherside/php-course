<?php

namespace Database\seeders\Content;

use Core\Seeders;

abstract class Base extends Seeders
{
    public function __construct(protected array $data = [])
    {
    }
}
