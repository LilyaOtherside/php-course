<?php

use App\Controllers\BooksController;
use Core\Enums\Group;
use Core\Router;

Router::group(Group::WEB, function () {
    Router::get('books/{id:\d+}/pages/{page:\d+}')
        ->controller([BooksController::class, 'show'])
        ->middlewares(['guest']);
    Router::get('books')
        ->controller([BooksController::class, 'index']);
    Router::get('books/{id:\d+}/edit')
        ->controller([BooksController::class, 'edit']);
    Router::post('books/{id:\d+}/update')
        ->controller([BooksController::class, 'update']);
    Router::get('books/create')
        ->controller([BooksController::class, 'create']);
    Router::post('books')
        ->controller([BooksController::class, 'store']);
    Router::post('books/{id:\d+}')
        ->controller([BooksController::class, 'delete']);
});
