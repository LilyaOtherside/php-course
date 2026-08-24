<?php

namespace Core;

use Exception;

class View
{
    public const string VIEW_PATH = BASE_DIR . '/views/';

    public static function render(string $template, array $data = []): void
    {
        $filePath = self::VIEW_PATH . $template . '.php';
        if (!file_exists($filePath)) {
            throw new Exception('View ' . $template . ' not found');
        }

        extract($data);

        require $filePath;
    }
}
