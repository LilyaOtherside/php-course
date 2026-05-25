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

class Food
{
    public function giveFood(Cat $cat)
    {
        //..
    }
}

class FoodChild extends Food
{
    public function giveFood(Animal|Cat $cat)
    {
        if ($cat instanceof Cat) {
            parent::giveFood($cat);
        }
    }
}

$food = new FoodChild();
$food->giveFood(new BengalCat);
