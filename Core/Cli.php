<?php

namespace Core;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;

class Cli
{
    const string COMMANDS_DIR = BASE_DIR . '/App/Commands';

    public function run(): void
    {
        $app = new Application();

        foreach($this->discoverCommands() as $class) {
            $app->addCommand(new $class());
        }

        $app->run();
    }

    private function discoverCommands(): array
    {
        $commands = [];

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(self::COMMANDS_DIR, RecursiveDirectoryIterator::SKIP_DOTS),
        );

        foreach ($iterator as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relative = str_replace(
                [self::COMMANDS_DIR . '/', '.php'],
                '',
                $file->getPathname()
            );
            $class = 'App\\Commands\\' . str_replace('/', '\\', $relative);

            if (
                class_exists($class) &&
                is_subclass_of($class, Command::class) &&
                !new ReflectionClass($class)->isAbstract()
            ) {
                $commands[] = $class;
            }
        }

        return $commands;
    }
}
