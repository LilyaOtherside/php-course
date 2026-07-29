<?php

use Core\DB;
use Core\Logger;

function isApi(): bool
{
    return isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json');
}

function container(): DI\Container
{
    return \Core\Container::getContainer();
}

function db(): PDO
{
    return DB::connect();
}

function slug(string $text): string
{
    return strtolower(trim(preg_replace('/[\s_]+/', '-', $text)));
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function redirectBack(): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    redirect($referer);
}

function route(string $path = ''): string
{
    return $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/' . $path;
}

function sortableLink(string $path, string $name, string $column): string
{
    $direction = !empty($_GET['orders'][$column]) && $_GET['orders'][$column] === 'asc' ? 'desc' : 'asc';
    $orders = $_GET['orders'] ?? [];
    $orders[$column] = $direction;

    $directionIcon = $direction === 'asc' ? '<i class="fa-solid fa-arrow-down"></i>' : '<i class="fa-solid fa-arrow-up"></i>';

    return sprintf(
        '<a href="%s">%s %s</a>',
        routeWithParams($path, compact('orders')),
        $directionIcon,
        $name
    );
}

function routeWithParams(string $path, array $params = []): string
{
    $uri = route($path);
    $params = array_filter(
        array_merge(
            $_GET,
            $params
        ),
        fn($v) => !is_null($v)
    );

    $uriParams = '';

    foreach ($params as $key => $value) {
        if (!is_array($value)) {
            $uriParams .= $key . '=' . $value . '&';
        } else {
            foreach ($value as $i => $v) {
                $uriParams .= $key . "[$i]=" . $v . '&';
            }
        }
    }

    return $uri . (!empty($uriParams) ? '?' . trim($uriParams, '&') : '');
}

function showError(string $key): string
{
    if (!empty($_SESSION['errors'][$key])) {
        $text = $_SESSION['errors'][$key];
        unset($_SESSION['errors'][$key]);

        return sprintf('<div class="form-text text-danger">%s</div>', $text);
    }
    return '';
}

function field(string $key): mixed
{
    $isExists = !empty($_SESSION['fields'][$key]);
    $value = $isExists ? $_SESSION['fields'][$key] : null;

    if ($isExists) {
        unset($_SESSION['fields'][$key]);
    }

    return $value;
}

function logger(string $message, array $data = [], bool $sql = false): void
{
    Logger::log($message, $data, $sql);
}

function price(string $price): string
{
    return "$price $";
}

function navLink(string $path, string $label, string $classes = ''): string
{
    $currentPath = trim(
        parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/',
        '/'
    );

    return sprintf(
        '<a href="%s" class="nav-link %s %s" %s>%s</a>',
        route($path),
        $classes,
        $currentPath === $path ? 'active disabled' : '',
        $currentPath === $path ? 'aria-current="page"' : '',
        ucfirst($label)
    );
}

function notify(string $message, string $type = 'success'): void
{
    $_SESSION['notifications'][$type][] = $message;
}

function showNotifications(): string
{
    $output = '';

    if (!empty($_SESSION['notifications'])) {
        $notifications = $_SESSION['notifications'];
        unset($_SESSION['notifications']);
        foreach ($notifications as $type => $data) {
            foreach ($data as $message) {
                $output .= sprintf(
                    '<div class="alert alert-%s alert-dismissible fade show" role="alert">%s</div>',
                    $type,
                    $message
                );
            }
        }
    }

    return $output;
}

function auth(): \Core\Auth\WebAuth
{
    return \Core\Auth\WebAuth::getInstance();
}

function isAjax(): bool
{
    return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
}
