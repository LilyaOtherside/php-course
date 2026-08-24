<?php

const BASE_DIR = __DIR__;

require_once BASE_DIR . '/bootstrap/app.php';

use Core\Cli;

try {
    new Cli()->run();
} catch (\Throwable $th) {
    dump($th->getMessage(), $th->getTrace());
    exit(1);
}
