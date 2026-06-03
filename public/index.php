<?php
defined('BASE_DIR') || define('BASE_DIR', dirname(__DIR__)); // __DIR__ -> public dirname() -> nt-php-04-26

// Single EntryPoint
try {
    require_once BASE_DIR . '/bootstrap/app.php';

    dd(getenv('DB_HOST'));
} catch (Throwable $e) {
    dd($e);
}
