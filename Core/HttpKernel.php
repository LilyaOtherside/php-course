<?php

namespace Core;

use App\Middlewares\AdminMiddleware;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\GuestMiddleware;
use Core\Enums\Group;
use Core\Middlewares\SessionMiddleware;
use Core\Responses\Contracts\Response;
use Core\Responses\ViewResponse;
use InvalidArgumentException;

class HttpKernel
{
    /**
     * Aliases for middlewares
     * @var array
     */
    static private array $aliases = [
        'guest' => GuestMiddleware::class,
        'auth' => AuthMiddleware::class,
        'session' => SessionMiddleware::class,
        'admin' => AdminMiddleware::class,
    ];

    static private array $groups = [
        Group::WEB->name => ['session'],
        Group::API->name => ['api'],
    ];

    static private array $responses = [
        Group::WEB->name => ViewResponse::class,
//        Group::API->name => ['api'],
    ];

    static public function responseHandler(Group $group): Response
    {
        return container()->get(static::$responses[$group->name]);
    }

    static public function resolve(Group $group, array $routeMiddlewares): array
    {
        $mergedAliases = array_unique([
            ...self::$groups[$group->name],
            ...$routeMiddlewares
        ]);

        return array_map(
            function (string $alias) {
                if (!isset(self::$aliases[$alias])) {
                    throw new InvalidArgumentException("Middleware alias [$alias] not defined]");
                }

                return container()->get(static::$aliases[$alias]);
            },
            $mergedAliases
        );
    }
}
