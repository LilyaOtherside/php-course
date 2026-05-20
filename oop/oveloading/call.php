<?php

const PDO_OPTIONS = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
const PDO_DSN = 'mysql:host=my_database;dbname=nt_04_db';
const PDO_USER = 'root';
const PDO_PASS = 'secret';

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

    public function __call(string $name, array $arguments)
    {
        $relationName = 'with' . ucfirst($name); // car -> withCar
        if (!method_exists($this, $relationName)) {
            throw new Exception("Call to undefined method or relation {$name}()");
        }
        call_user_func_array([$this, $relationName], $arguments);
    }

    public function toArray(): array
    {
        return $this->attributes;
    }

    public function __serialize(): array
    {
        return array_filter($this->attributes, fn (string $key) => $key !== 'id', ARRAY_FILTER_USE_KEY);
    }

    public function __toString(): string
    {
        return 'You are trying to echo class ' . $this::class;
    }
}

class Driver extends Model
{
    protected function withCar(): void
    {
        $pdo = new PDO(PDO_DSN, PDO_USER, PDO_PASS, PDO_OPTIONS);

        $query = $pdo->prepare('SELECT * FROM cars WHERE id = :car_id');
        $query->bindValue(':car_id', $this->attributes['car_id']);
        $query->execute();

        $this->attributes['car'] = $query->fetchObject(Car::class);
    }
}

class Car extends Model
{
}

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO(PDO_DSN, PDO_USER, PDO_PASS, PDO_OPTIONS);

//    $query = $pdo->prepare('SELECT * FROM cars');
    $query = $pdo->prepare('SELECT * FROM drivers WHERE id = :driver_id');
    $query->bindValue(':driver_id', 7, PDO::PARAM_INT);
    $query->execute();

    $driver = $query->fetchObject(Driver::class);

    echo $driver;
} catch (Exception $exception) {
    var_dump($exception->getMessage());
    die();
}

