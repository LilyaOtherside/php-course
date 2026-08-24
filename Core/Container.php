<?php

namespace Core;

use DI\Container as DiContainer;
use DI\ContainerBuilder;

class Container
{
    static protected ?DiContainer $container = null;
    static protected ?ContainerBuilder $builder = null;

    static public function getContainer(): DiContainer
    {
        if (null === static::$container) {
            static::$container = static::getBuilder()->build();
        }

        return static::$container;
    }

    static protected function getBuilder(): ContainerBuilder
    {
        if (null === static::$builder) {
            static::$builder = new ContainerBuilder();
            static::$builder->useAttributes(true);
            static::$builder->addDefinitions(BASE_DIR . '/configs/di.php');
        }

        return static::$builder;
    }
}
