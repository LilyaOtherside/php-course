<?php

namespace Core\Traits;

trait Singleton
{
    static protected ?self $instance = null;

    static public function getInstance(): self
    {
        if (null === static::$instance) {
            static::$instance = new self();
        }

        return static::$instance;
    }
}
