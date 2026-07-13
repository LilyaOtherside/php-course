<?php

use Core\Enums\Group;
use Core\Router;

Router::group(Group::WEB, function () {
    Router::get('')
        ->controller([\App\Controllers\HomeController::class])
        ->middlewares(['auth']);

    Router::get('login')
        ->controller([\App\Controllers\AuthController::class, 'login'])
        ->middlewares(['guest']);
    Router::post('auth')
        ->controller([\App\Controllers\AuthController::class, 'auth'])
        ->middlewares(['guest']);

    Router::get('admin')
        ->controller([\App\Controllers\Admin\DashboardController::class])
        ->middlewares(['auth']);
});

// TODO
//Router::group(Group::WEB, function () {
//    Router::get('')
//        ->controller([\App\Controllers\Admin\DashboardController::class])
//        ->middlewares(['auth', 'admin']);
//    Router::resource('products', ProductsController::class);
//}, 'admin');
