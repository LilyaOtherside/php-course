<?php

class Animal
{
}

class Cat extends Animal
{
}

class BengalCat extends Cat
{
}

class FreeZooException extends Exception {}

class FreeZoo
{
    public function giveAnimal(): Cat
    {
        if (true) {
            throw new FreeZooException('Free zoo exception error message');
        }

        return new Cat;
    }
}

class PrivateZooException extends FreeZooException {}

class PrivateZoo extends FreeZoo
{
    public function giveAnimal(): Cat|BengalCat
    {
        if (true) {
            throw new PrivateZooException('exception error message');
        }

        return new BengalCat;
    }
}

try {
    $obj = new PrivateZoo();
    $obj->giveAnimal();
} catch (FreeZooException $e) {
    dd($e);
}
