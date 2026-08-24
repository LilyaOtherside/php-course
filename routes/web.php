<?php

use App\Controllers\Admin\ProductsController;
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
});

Router::group(Group::WEB, function () {
    Router::get('')
        ->controller([\App\Controllers\Admin\DashboardController::class])
        ->middlewares(['auth', 'admin']);
    Router::resource('products', ProductsController::class, ['auth', 'admin'], ['show']);
}, 'admin');
