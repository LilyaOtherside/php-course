<?php

namespace Core;
// MVC Routinggit status
use Core\Enums\Group;
use Core\Middlewares\Middleware;
use Core\Traits\Router\RouteBuilder;
use Core\Traits\Router\RouterResource;
use Core\Traits\Singleton;
use Exception;
use ReflectionMethod;
use ReflectionParameter;

class Router
{
    use Singleton, RouteBuilder, RouterResource;

    /**
     * @var array
     *
     * $routes = [
     *  'GET' => [],
     *  'POST' => [],
     *]
     */
    protected array $routes = [], $params = [];
    public string $currentRoute = '', $currentHttpMethod = '', $prefix = '';
    protected array $convertTypes = [
        'd' => 'int',
        '.' => 'string'
    ];
    public Group $group;

    static public function dispatch(string $uri): void
    {
        $router = static::getInstance();
        $uri = $router->removeQueryVariables($uri) |> (fn(string $uri) => trim($uri, '/'));

        if (!$router->match($uri)) {
            throw new Exception('Page not found', 404);
        }

        $middlewares = HttpKernel::resolve(
            static::getGroup(),
            $router->params['middlewares'] ?? []
        );
        $request = $router->buildRequest($uri);
        $controllerAction = $router->buildControllerAction();

        $chain = array_reverse($middlewares) |>
                (fn(array $middlewares) => array_reduce(
                    $middlewares,
                    function (callable $next, Middleware $middleware) {
                        return fn (Request $request) => $middleware->handle($request, $next);
                    },
                    $controllerAction
                ));

        HttpKernel::responseHandler(static::getGroup())
            ->render($request, $chain);
    }

    protected function buildControllerAction(): callable
    {
        $callable = $this->params['action']
            ? [$this->params['controller'], $this->params['action']]
            : $this->params['controller'];

        return fn(Request $request) => container()->call(
            $callable,
            ['request' => $request]
        );
    }

    protected function buildRequest(string $uri): Request
    {
        $reflection = new ReflectionMethod($this->params['controller'], $this->params['action'] ?? '__invoke');
        $requestParam = array_find($reflection->getParameters(), fn(ReflectionParameter $param) => $param->getName() === 'request');
        $requestType = $requestParam?->getType()?->getName() ?? Request::class;

        return container()->make(
            $requestType,
            [
                'currentUri' => $uri,
                'group' => static::getGroup(),
                'params' => $this->params['args'] ?? []
            ]
        );
    }

    protected function match(string $uri): bool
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

        return false;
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
