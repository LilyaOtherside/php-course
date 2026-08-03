<?php

use App\Controllers\Admin\CategoriesController;
use App\Controllers\Admin\IngredientsController;
use App\Controllers\Admin\ProductsController;
use App\Controllers\Admin\UsersController;
use App\Controllers\OrdersController;
use Core\Enums\Group;
use Core\Router;

Router::group(Group::WEB, function () {
    Router::get('')
        ->controller([\App\Controllers\HomeController::class])
        ->middlewares(['auth']);

    Router::get('login')
        ->controller([\App\Controllers\AuthController::class, 'login'])
        ->middlewares(['guest']);
    Router::post('logout')
        ->controller([\App\Controllers\AuthController::class, 'logout'])
        ->middlewares(['auth']);
    Router::post('auth')
        ->controller([\App\Controllers\AuthController::class, 'auth'])
        ->middlewares(['guest']);

    Router::get('cart')
        ->controller([\App\Controllers\CartController::class, 'index'])
        ->middlewares(['auth']);
    Router::post('cart/add')
        ->controller([\App\Controllers\CartController::class, 'add'])
        ->middlewares(['auth']);
    Router::post('cart/update')
        ->controller([\App\Controllers\CartController::class, 'update'])
        ->middlewares(['auth']);
    Router::post('cart/remove')
        ->controller([\App\Controllers\CartController::class, 'remove'])
        ->middlewares(['auth']);

    Router::resource('orders', OrdersController::class, ['auth'], ['create', 'edit', 'destroy', 'update']);
});

Router::group(Group::WEB, function () {
    Router::get('')
        ->controller([\App\Controllers\Admin\DashboardController::class])
        ->middlewares(['auth', 'admin']);
    Router::resource('products', ProductsController::class, ['auth', 'admin'], ['show']);
    Router::resource('categories', CategoriesController::class, ['auth', 'admin'], ['show']);
    Router::resource('ingredients', IngredientsController::class, ['auth', 'admin'], ['show']);
    Router::resource('users', UsersController::class, ['auth', 'admin'], ['show']);
}, 'admin');
