<?php

use App\Controllers\CartController;
use function DI\autowire;
use function DI\get;

return [
    CartController::class => autowire(CartController::class)
        ->constructorParameter('cart', get(\App\Services\Cart\CartService::class))
        ->lazy(),
    \App\Controllers\OrdersController::class => autowire(CartController::class)
        ->constructorParameter('cart', get(\App\Services\Cart\CartService::class))
        ->lazy(),
];
