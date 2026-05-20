<?php

trait A
{
    public function smallTalk()
    {
        return 'a';
    }

    public function bigTalk()
    {
        return 'A';
    }
}

trait B
{
    public function smallTalk()
    {
        return 'b';
    }

    public function bigTalk()
    {
        return 'B';
    }
}

class Talker
{
    use A, B {
        B::smallTalk insteadof A;
        A::bigTalk insteadof B;
    }
}

class Aliased_Talker
{
    use A, B {
        B::smallTalk insteadof A;
        A::bigTalk insteadof B;
        B::bigTalk as talk;
        A::smallTalk as protected smallA;
    }
}

$test = new Aliased_Talker();
var_dump($test->smallTalk());
var_dump($test->bigTalk());
var_dump($test->talk());
