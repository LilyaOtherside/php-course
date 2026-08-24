<?php

namespace Core;

use Core\Auth\Auth;
use Core\Auth\WebAuth;
use Core\Enums\Group;

class Request
{
    public function __construct(
        protected string $currentUri,
        protected Group $group,
        protected array $params = []
    )
    {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($this->all()[$key]);
    }

    public function request(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }

    public function requestHas(string $key): bool
    {
        return isset($this->params[$key]);
    }

    public function all(): array
    {
        $rawData = file_get_contents('php://input')
            |> (fn (string $raw) => json_validate($raw) ? json_decode($raw, true) : []);

        return [
            ...$_GET,
            ...$_POST,
            ...$rawData,
        ];
    }

    public function files(): array
    {
        return $_FILES;
    }

    public function auth(): Auth
    {
        return WebAuth::getInstance();
    }
}
