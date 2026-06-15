<?php

const BASE_DIR = __DIR__;

require BASE_DIR . '/vendor/autoload.php';

use Core\Cli;
use Dotenv\Dotenv;

Dotenv::createUnsafeImmutable(BASE_DIR)->load();

try {
    new Cli()->run();
} catch (\Throwable $th) {
    dump($th->getMessage(), $th->getTrace());
    exit(1);
}
