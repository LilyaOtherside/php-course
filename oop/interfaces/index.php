<?php

interface Soundable
{
    public function makeSound(): void;
}

interface Movable
{
    public function move(string $direction): void;
}

interface Animalll extends Soundable, Movable
{

}

class Dog implements Animalll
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

class Cat implements Animalll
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

function giveMeAnimalll(Animalll $Animalll): void
{
    $Animalll->move('up');
    $Animalll->move('down');
}

giveMeAnimalll(new Dog);
giveMeAnimalll(new Cat);
