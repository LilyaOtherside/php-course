<?php

namespace Core\Middlewares\Contracts;

use Core\Request;

interface MiddlewareContract
{
    public function handle(Request $request, callable $next): array;
}
