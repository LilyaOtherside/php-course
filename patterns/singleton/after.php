<?php

class DB
{
    private static ?PDO $pdo = null;


    static public function connection(): PDO
    {
        var_dump('connection before');
        if (is_null(static::$pdo)) {
            var_dump('connection create instance');
            static::$pdo = new PDO('mysql:host=my_database;dbname=nt_04_db', 'root', 'secret', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return static::$pdo;
    }

    public static function getAllCars(): array
    {
        return static::connection()->query("SELECT * FROM cars")->fetchAll();
    }
}

$cars = DB::getAllCars();
var_dump(count($cars));

$cars = DB::getAllCars();
var_dump(count($cars));

$drivers = DB::connection()->query("SELECT * FROM drivers")->fetchAll();
var_dump(count($drivers));
