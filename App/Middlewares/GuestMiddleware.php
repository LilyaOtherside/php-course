<?php

namespace App\Middlewares;

use Core\Middlewares\Middleware;
use Core\Request;

class GuestMiddleware extends Middleware
{

    protected function process(Request $request, callable $next)
    {
        if ($request->auth()->exists()) {
            redirect('/');
        }

        return $next($request);
    }
}
