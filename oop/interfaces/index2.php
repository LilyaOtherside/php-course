<?php

interface Soundable
{
    public function makeSound(): void;
}

interface Movable
{
    public function move(string $direction): void;
}

interface IAnimallll extends Soundable, Movable
{

}

abstract class Animallll implements IAnimallll
{
    public function move(string $direction): void
    {
        var_dump('Moving ' . $direction);
        $this->makeSound();
    }
}

class Dog extends Animallll
{
    public function makeSound(): void
    {
        var_dump('Woof');
    }
}

class Cat extends Animallll
{
    public function makeSound(): void
    {
        var_dump('Meow');
    }
}

function giveMeAnimallll(Animallll $Animallll): void
{
    $Animallll->move('up');
    $Animallll->move('down');
}

giveMeAnimallll(new Dog);
giveMeAnimallll(new Cat);
