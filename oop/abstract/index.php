<?php

abstract class Animall
{
    abstract protected function makeSound(): void;

    public function move(string $direction): void
    {
        var_dump('Moving ' . $direction);
        $this->makeSound();
    }
}

class Dog extends Animall
{
    protected function makeSound(): void
    {
        var_dump('Woof');
    }
}

class Cat extends Animall
{
    protected function makeSound(): void
    {
        var_dump('Meow');
    }
}

function giveMeAnimall(Animall $Animall): void
{
    $Animall->move('up');
    $Animall->move('down');
}

giveMeAnimall(new Dog);
giveMeAnimall(new Cat);
