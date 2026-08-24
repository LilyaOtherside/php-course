<?php

namespace Core\Responses\Contracts;

use Core\Request;

interface Response
{
    public function render(Request $request, callable $callable): void;
}
