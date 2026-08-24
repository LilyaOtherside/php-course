<?php

namespace App\Middlewares;

use Core\Middlewares\Middleware;
use Core\Request;

class AdminMiddleware extends Middleware
{
    protected function process(Request $request, callable $next)
    {
        if (!$request->auth()->isAdmin()) {
            redirectBack();
        }

        return $next($request);
    }
}
