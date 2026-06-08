<?php

use App\Controllers\BooksController;
use Core\Enums\Group;
use Core\Router;

Router::group(Group::API, function () {
    Router::get('books/{id:\d+}')
        ->controller([BooksController::class, 'show']);
    Router::get('books')
        ->controller([BooksController::class, 'index']);
    Router::put('books/{id:\d+}')
        ->controller([BooksController::class, 'update']);
    Router::post('books')
        ->controller([BooksController::class, 'store']);
    Router::delete('books/{id:\d+}')
        ->controller([BooksController::class, 'delete']);
});
