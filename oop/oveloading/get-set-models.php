<?php

class Model
{
    protected array $attributes = [];

    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    public function __get(string $name): mixed
    {
        return $this->attributes[$name] ?? null;
    }

    public function toArray(): array
    {
        return $this->attributes;
    }
}

class Car extends Model
{
}

class Driver extends Model {}

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO('mysql:host=my_database;dbname=nt_04_db', 'root', 'secret', $options);

//    $query = $pdo->prepare('SELECT * FROM cars');
    $query = $pdo->prepare('SELECT * FROM drivers');
    $query->execute();

    $drivers = $query->fetchAll(PDO::FETCH_CLASS, Driver::class);

    foreach ($drivers as $driver) {
        var_dump($driver->name . ' - ' . $driver->phone);
    }
} catch (Exception $exception) {
    var_dump($exception->getMessage());
    die();
}
