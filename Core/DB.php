<?php

namespace Core;

use PDO;

class DB
{
    static protected ?PDO $pdo = null;

    static public function connect(): PDO
    {
        if (static::$pdo === null) {
            $dsn = 'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_DATABASE');

            static::$pdo = new PDO(
                $dsn,
                getenv('DB_USER'),
                getenv('DB_PASSWORD'),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }

        return static::$pdo;
    }

    static public function reset(): void
    {
        static::$pdo = null;
    }

    static public function set(PDO $pdo): void
    {
        static::$pdo = $pdo;
    }
}
