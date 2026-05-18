<?php

abstract class Animal
{
    abstract protected function makeSound(): void;

    public function move(string $direction): void
    {
        var_dump('Moving ' . $direction);
        $this->makeSound();
    }
}

class Dog extends Animal
{
    protected function makeSound(): void
    {
        var_dump('Woof');
    }
}

class Cat extends Animal
{
    protected function makeSound(): void
    {
        var_dump('Meow');
    }
}

function giveMeAnimal(Animal $animal): void
{
    $animal->move('up');
    $animal->move('down');
}

giveMeAnimal(new Dog);
giveMeAnimal(new Cat);
