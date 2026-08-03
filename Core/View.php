<?php

namespace Core;

use Exception;

class View
{
    public const string VIEW_PATH = BASE_DIR . '/views/';

    static public function render(string $template, array $data = []): void
    {
        $filePath = self::VIEW_PATH . $template . '.php';
        if (!file_exists($filePath)) {
            throw new Exception('View ' . $template . ' not found');
        }

        extract($data);

        require $filePath;
    }

    static public function renderToString(string $template, array $data = []): string
    {
        ob_start();

        try {
            static::render($template, $data);
        } catch (Exception $exception) {
            ob_end_flush();
            throw $exception;
        }

        return ob_get_clean();
    }

    static public function paginate(string $url, array $data = [], int $buffer = 2): void
    {
        if (empty($data) || empty($data['total']) || $data['total'] < 1) {
            return;
        }

        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = isset($_GET['perPage']) ? (int)$_GET['perPage'] : 10;
        $links = [];

        $min = max($data['current_page'] - $buffer, 1);
        $max = min($data['current_page'] + $buffer, $data['total_pages']);

        $first = $min > 1 ? 1 : null;
        $last = $max < $data['total_pages'] ? $data['total_pages'] : null;

        for ($i = 1; $i <= $data['total_pages']; $i++) {
            if ($i >= $min && $i <= $max) {
                $links['links'][] = [
                    'url' => routeWithParams($url, ['page' => $i, 'perPage' => $perPage]),
                    'active' => ($currentPage == $i),
                    'label' => $i
                ];
            }
        }

        if ($first) {
            $links['first'] = [
                'url' => routeWithParams("$url", ['page' => $first, 'perPage' => $perPage]),
                'active' => ($currentPage == $first),
            ];
        }

        if ($last) {
            $links['last'] = [
                'url' => routeWithParams("$url", ['page' => $last, 'perPage' => $perPage]),
                'active' => ($currentPage == $last),
            ];
        }

        static::render('parts/pagination', $links);
    }
}
