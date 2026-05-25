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

class FreeZoo
{
    public function giveAnimal(): Cat
    {
        return new Cat;
    }
}

class PrivateZoo extends FreeZoo
{
    public function giveAnimal(): Cat|BengalCat
    {
        return new BengalCat;
    }
}
