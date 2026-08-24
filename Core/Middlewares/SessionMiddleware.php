<?php

namespace Core\Middlewares;

use Core\Request;

class SessionMiddleware extends Middleware
{

    protected function process(Request $request, callable $next)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        return $next($request);
    }
}
