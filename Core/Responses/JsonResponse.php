<?php

namespace Core\Responses;

use Core\Request;
use Core\Responses\Contracts\Response;

class JsonResponse implements Response
{
    public function render(Request $request, callable $callable): void
    {
        $response = $callable($request);

        http_response_code($response['code']);
        header('Content-Type: application/json');
        header('Status: ' . $response['code']);

        echo json_encode($response['data']);
        die();
    }
}