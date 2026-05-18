<?php

interface Soundable
{
    public function makeSound(): void;
}

interface Movable
{
    public function move(string $direction): void;
}

interface Animal extends Soundable, Movable
{

}

class Dog implements Animal
{
    public function makeSound(): void
    {
        var_dump('Woof');
    }

    public function move(string $direction): void
    {
        var_dump('Moving ' . $direction);
        $this->makeSound();
    }
}

class Cat implements Animal
{
    public function makeSound(): void
    {
        var_dump('Meow');
    }

    public function move(string $direction): void
    {
        var_dump('Moving ' . $direction);
        $this->makeSound();
    }
}

function giveMeAnimal(Animal $animal): void
{
    $animal->move('up');
    $animal->move('down');
}

giveMeAnimal(new Dog);
giveMeAnimal(new Cat);
