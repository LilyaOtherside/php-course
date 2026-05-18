<?php

interface Soundable
{
    public function makeSound(): void;
}

interface Movable
{
    public function move(string $direction): void;
}

interface IAnimal extends Soundable, Movable
{

}

abstract class Animal implements IAnimal
{
    public function move(string $direction): void
    {
        var_dump('Moving ' . $direction);
        $this->makeSound();
    }
}

class Dog extends Animal
{
    public function makeSound(): void
    {
        var_dump('Woof');
    }
}

class Cat extends Animal
{
    public function makeSound(): void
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
