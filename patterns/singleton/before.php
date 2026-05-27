<?php

class DB
{
    private PDO $pdo;

    public function __construct()
    {
        var_dump('CONSTRUCT');
        $this->pdo = new PDO('mysql:host=my_database;dbname=nt_04_db', 'root', 'secret', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function getAllCars(): array
    {
        return $this->pdo->query("SELECT * FROM cars")->fetchAll();
    }
}

$db = new DB();
$cars = $db->getAllCars();
var_dump($cars);

$db = new DB();
$cars = $db->getAllCars();
var_dump($cars);

$db = new DB();
$cars = $db->getAllCars();
var_dump($cars);
