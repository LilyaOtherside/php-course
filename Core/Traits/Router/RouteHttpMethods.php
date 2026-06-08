<?php

namespace Core\Traits\Router;

use Core\Enums\HttpMethods;

trait RouteHttpMethods
{
    static public function get(string $uri): static
    {
        return static::setUri($uri)->setHttpMethod(HttpMethods::GET);
    }
    static public function post(string $uri): static
    {
        return static::setUri($uri)->setHttpMethod(HttpMethods::POST);
    }
    static public function put(string $uri): static
    {
        return static::setUri($uri)->setHttpMethod(HttpMethods::PUT);
    }
    static public function delete(string $uri): static
    {
        return static::setUri($uri)->setHttpMethod(HttpMethods::DELETE);
    }

    protected function setHttpMethod(HttpMethods $method): static
    {
        $this->currentHttpMethod = $method->value;
        $this->routes[$this->group->value][$method->value][$this->currentRoute] = [];
        return $this;
    }
}
