<?php

namespace Core\Auth;

use App\Enums\RolesEnum;
use App\Models\User;

abstract class Auth
{
    static protected ?Auth $instance = null;

    static public function getInstance(): Auth
    {
        if (is_null(static::$instance)) {
            static::$instance = new static();
        }
        return static::$instance;
    }

    static public function reset(): void
    {
        static::$instance = null;
    }

    abstract public function set(User $user): void;

    abstract public function data(): ?array;

    abstract public function destroy(): void;

    public function exists(): bool
    {
        return !empty($this->data());
    }

    public function get(string $key): mixed
    {
        return $this->data()[$key] ?? null;
    }

    public function isAdmin(): bool
    {
        return static::exists() && $this->data()['role'] === RolesEnum::ADMIN->value;
    }
}
