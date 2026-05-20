<?php

class HelloWorld
{
    public function __invoke()
    {
        echo 'Hello World!';
    }
}

$test = new HelloWorld();

$test();

