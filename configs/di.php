<?php

use App\Services\Cart\CartService;
use App\Services\Cart\Contracts\CartContract;
use function DI\get;

return [
    CartContract::class => get(CartService::class)
];
