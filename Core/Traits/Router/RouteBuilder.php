<?php
namespace Core\Traits\Router;

use Core\Controller;
use Core\Enums\Group;
use Exception;

trait RouteBuilder
{
    use RouteHttpMethods;

    static protected function setUri(string $uri): static
    {
        $router = static::getInstance(); // Singleton
        $router->currentRoute = $router->prefix . (!empty($uri) ? '/' . $uri : $uri)
                |> (fn (string $uri) => trim($uri, '/'))
                |> (fn (string $uri) => preg_replace('/\//', '\\/', $uri))
                |> (fn (string $uri) => preg_replace('/{([\w-]+):([^}]+)}/', '(?P<$1>$2)', $uri))
                |> (fn (string $uri) => "/^{$uri}$/i");

        return $router;
    }

    /**
     * @param array<int, string> $data
     * @return void
     */
    public function controller(array $data): static
    {
        if (empty($data)) {
            throw new Exception('Controller name cannot be empty');
        }

        $controller = $data[0];

        if (!class_exists($controller)) {
            throw new Exception('Controller class "' . $controller . '" does not exist');
        }

        if (!is_subclass_of($controller, Controller::class)) {
            throw new Exception("Controller class '{$controller}' does not extend Controller");
        }

        $this->routes[$this->group->value][$this->currentHttpMethod][$this->currentRoute]['controller'] = $controller;
        $this->routes[$this->group->value][$this->currentHttpMethod][$this->currentRoute]['action'] = null;

        if (!empty($data[1])) {
            if (!method_exists($controller, $data[1])) {
                throw new Exception('Controller class "' . $controller . '" does not implement method: ' . $data[1]);
            }
            $this->routes[$this->group->value][$this->currentHttpMethod][$this->currentRoute]['action'] = $data[1];
        }

        return $this;
    }

    public function middlewares(array $middlewares): static
    {
        $this->routes[$this->group->value][$this->currentHttpMethod][$this->currentRoute]['middlewares'] = $middlewares;
        return $this;
    }

    static public function group(Group $group, callable $function, ?string $prefix = null): void
    {
        $router = static::getInstance();
        $router->group = $group;

        if ($prefix) {
            $router->prefix = $prefix;
        }

        $function();
    }
}
