<?php

namespace App\Middlewares;

use Core\Middlewares\Middleware;
use Core\Request;

class AuthMiddleware extends Middleware
{

    protected function process(Request $request, callable $next)
    {
        if (true) {
            redirect('/login');
        }

        return $next($request);
    }
}
