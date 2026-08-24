<?php

use Core\DB;

function isApi(): bool
{
    return isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json');
}

function container(): DI\Container
{
    return \Core\Container::getContainer();
}

function db(): PDO
{
    return DB::connect();
}

function slug(string $text): string
{
    return strtolower(trim(preg_replace('/[\s_]+/', '-', $text)));
}
