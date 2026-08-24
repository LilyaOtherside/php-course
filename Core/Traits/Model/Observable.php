<?php

namespace Core\Traits\Model;

trait Observable
{
    static protected array $observers = [];

    static public function observe(string|object $observer): void
    {
        static::$observers[static::class][] = is_string($observer) ? container()->make($observer) : $observer;
    }

    static public function getObservers(): array
    {
        return static::$observers;
    }

    static protected function hasObservers(): bool
    {
        return !empty(static::$observers[static::class]);
    }

    static protected function fireModelEvent(string $event, self ...$model): bool
    {
        foreach(static::$observers[static::class] ?? [] as $observer) {
            if (method_exists($observer, $event) && $observer->$event(...$model) === false) {
                return false;
            }
        }

        return true;
    }
}
