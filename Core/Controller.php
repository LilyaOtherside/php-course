<?php

namespace Core;

abstract class Controller
{
    protected function response(string $template, array $data = []): array
    {
        return compact('template', 'data');
    }
}
