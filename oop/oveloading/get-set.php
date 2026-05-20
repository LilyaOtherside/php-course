<?php

class Student
{
    public function __construct(
        private string $name,
        private int $age
    ) {}

    public function __get(string $varName): mixed
    {
        if (!property_exists($this, $varName)) {
            die('Property "' . $varName . '" does not exist');
        }

        return $this->$varName;
    }

    public function __set(string $name, $value): void
    {
        if (!property_exists($this, $name)) {
            die('Property "' . $name . '" does not exist');
        }
        $this->$name = $value;
    }

    public function __isset(string $name): bool
    {
        if (!property_exists($this, $name)) {
            throw new Exception('Property "' . $name . '" does not exist');
        }
        return true;
    }

    public function __unset(string $name): void
    {
        // TODO: Implement __unset() method.
    }
}

$student = new Student('Denys', 30);

$student->name = 'Alex';

var_dump(isset($student->test));
unset($student->test);
