<?php

namespace Core\Middlewares;

use Core\Middlewares\Contracts\MiddlewareContract;
use Core\Request;

abstract class Middleware implements MiddlewareContract
{
    public function __construct(private ?MiddlewareContract $next = null)
    {
    }

    public function link(?Middleware $next): Middleware
    {
        $this->next = $next;
        return $next;
    }

    public function handle(Request $request, callable $next): array
    {
        $next = $this->next
            ? fn (Request $request) => $this->next->handle($request, $next)
            : $next;

        return $this->process($request, $next);
    }

    abstract protected function process(Request $request, callable $next);
}
