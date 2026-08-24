<?php

namespace Core\Responses;

use Core\Request;
use Core\Responses\Contracts\Response;
use Core\View;

class ViewResponse implements Response
{
    public function render(Request $request, callable $callable): void
    {
        $response = $callable($request);

        // View
        View::render(...$response);
    }
}