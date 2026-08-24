<?php

namespace App\Middlewares;

use Core\Middlewares\Middleware;
use Core\Request;

class GuestMiddleware extends Middleware
{

    protected function process(Request $request, callable $next)
    {
//        if (auth()->exists()) {
//            redirect(); //
//        }

        return $next($request);
    }
}
