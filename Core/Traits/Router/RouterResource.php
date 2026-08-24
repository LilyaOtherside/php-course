<?php

namespace Core\Traits\Router;

use Core\Enums\Group;
use Core\Enums\HttpMethods;

trait RouterResource
{
    static public function resource(string $name, string $controller, array $middlewares = [], array $excepts = [], bool $withIds = true): void
    {
        static::setResource($name, $controller, $middlewares, $excepts, $withIds);
    }
    static public function apiResource(string $name, string $controller, array $middlewares = [], array $excepts = [], bool $withIds = true): void
    {
        static::setResource($name, $controller, $middlewares, $excepts, $withIds, Group::API);
    }

    /**
     * @param string $name
     * @param string $controller
     * @param array $middlewares
     * @param array $excepts
     * @param bool $withIds - id | slug
     * @param \Core\Enums\Group $group
     * @return void
     */
    static protected function setResource(
        string $name,
        string $controller,
        array $middlewares = [],
        array $excepts = [],
        bool $withIds = true,
        Group $group = Group::WEB
    ): void
    {
        foreach (static::actions($name, $withIds, $group) as $action => $route) {
            if (!in_array($action, $excepts)) {
                static::setUri($route['path'])
                    ->setHttpMethod($route['method'])
                    ->controller([$controller, $action])
                    ->middlewares($middlewares);
            }
        }
    }

    static protected function actions(string $name, bool $withIds = true, Group $group = Group::WEB): array
    {
        // id = 4
        // slug = samsung-phone...
        $partial = $withIds ? '{id:\d+}' : '{slug:.+}';

        $routes = [
            'index' => [
                'path' => $name,
                'method' => HttpMethods::GET
            ],
            'show' => [
                'path' => "$name/$partial",
                'method' => HttpMethods::GET
            ],
            'store' => [
                'path' => "$name/store",
                'method' => HttpMethods::POST
            ],
            'update' => [
                'path' => "$name/$partial/update",
                'method' => $group === Group::WEB ? HttpMethods::POST : HttpMethods::PUT
            ],
            'destroy' => [
                'path' => "$name/$partial/destroy",
                'method' => $group === Group::WEB ? HttpMethods::POST : HttpMethods::DELETE
            ]
        ];

        if ($group === Group::WEB) {
            $routes = array_merge($routes, [
                'create' => [
                    'path' => "$name/create",
                    'method' => HttpMethods::GET
                ],
                'edit' => [
                    'path' => "$name/$partial/edit",
                    'method' => HttpMethods::GET
                ],
            ]);
        }

        return $routes;
    }
}
