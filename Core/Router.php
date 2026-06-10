<?php

namespace Core;

use Core\Enums\Group;
use Core\Traits\Router\RouteBuilder;
use Core\Traits\Singleton;
use Exception;
use ReflectionMethod;
use ReflectionParameter;

class Router
{
    use Singleton, RouteBuilder;

    /**
     * @var array
     *
     * $routes = [
     *  'GET' => [],
     *  'POST' => [],
     *]
     */
    protected array $routes = [], $params = [];
    public string $currentRoute = '', $currentHttpMethod = '';
    protected array $convertTypes = [
        'd' => 'int',
        '.' => 'string'
    ];
    public Group $group;

    static public function dispatch(string $uri): void
    {
        $router = static::getInstance();
        $uri = $router->removeQueryVariables($uri) |> (fn(string $uri) => trim($uri, '/'));

        if ($router->match($uri)) {
            call_user_func(
                [
                    new $router->params['controller'],
                    $router->params['action'] ?? '__invoke'
                ],
                $router->buildRequest($uri)
            );
        }

        dd($uri);
    }

    protected function buildRequest(string $uri): Request
    {
        $reflection = new ReflectionMethod($this->params['controller'], $this->params['action'] ?? '__invoke');
        $requestParam = array_find($reflection->getParameters(), fn (ReflectionParameter $param) => $param->getName() === 'request');
        $requestType = $requestParam?->getType()?->getName() ?? Request::class;

        return container()->make(
            $requestType,
            [
                'currentUri' => $uri,
                'group' => static::getGroup(),
                'params' => $router->params['args'] ?? []
            ]
        );
    }

    protected function match(string $uri): true
    {
        $group = static::getGroup();
        $method = strtoupper($_SERVER['REQUEST_METHOD']);

        $routes = $this->routes[$group->value][$method] ?? [];

        foreach ($routes as $regex => $params) {
            if (preg_match($regex, $uri, $matches)) {
                $this->params = $this->buildParams($regex, $matches, $params);
                return true;
            }
        }

        throw new Exception(__CLASS__ . ": Route [$uri] not found.", 404);
    }

    protected function buildParams(string $regex, array $matches, array $params): array
    {
        preg_match_all('/\(\?P<[\w]+>\\\\?([\w\.][\+]*)\)/', $regex, $types);

        if ($types) {
            $uriParams = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $dataTypes = array_map(
                fn(string $val) => str_replace('+', '', $val),
                array_last($types)
            );
            $step = 0;

            foreach ($uriParams as $key => $value) {
                settype($value, $this->convertTypes[$dataTypes[$step]]);
                $params['args'][$key] = $value;
                $step++;
            }
        }

        return $params;
    }

    protected function removeQueryVariables(string $uri): string
    {
        return preg_replace('/([\w\/\d\-_]+)(\?[\w=\d\&\%\[\]\-\_\:\+\"\"\'\']+)/i', '$1', $uri);
    }

    static public function getGroup(): Group
    {
        return isApi() ? Group::API : Group::WEB;
    }
}
