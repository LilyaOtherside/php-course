<?php

namespace Core;

abstract class Controller
{
    protected function response(string $template, array $data = []): array
    {
        return compact('template', 'data');
    }

    protected function responseApi(int $code, array $data = []): array
    {
        return compact('code', 'data');
    }

    protected function redirect(string $path, array $errors = [], array $fields = []): void
    {
        $url = route($path);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
        }
        if (!empty($fields)) {
            $_SESSION['fields'] = $fields;
        }

        redirect($url);
    }
}
