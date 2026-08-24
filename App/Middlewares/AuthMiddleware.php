<?php

namespace App\Middlewares;

use Core\Middlewares\Middleware;
use Core\Request;

class AuthMiddleware extends Middleware
{

    protected function process(Request $request, callable $next)
    {
        if (!$request->auth()->exists()) {
            redirect('/login');
        }

        return $next($request);
    }
}
