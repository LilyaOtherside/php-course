<?php

trait Operations
{
    public function division(float $number): static
    {
        if ($number == 0) {
            throw new Exception('Division cannot be zero');
        }

        $this->result /= $number;
//        $this->result = $this->result / $number;
        return $this;
    }

    public function multiply(float $number): static
    {
        $this->result *= $number;
//        $this->result = $this->result * $number;
        return $this;
    }
}

class Calculator
{
    protected float $result = 0;

    /**
     * @param float ...$values
     * @return $this
     */
    public function add(float ...$values): Calculator // static
    {
        // $values = [] from float values
        $this->result += array_sum($values);
        return $this;
    }

    public function minus(float ...$values): static
    {
        // $values = [] from float values
        $this->result -= array_sum($values);
        return $this;
    }

    public function result(): float
    {
        return $this->result;
    }
}

class ExtendedCalculator extends Calculator
{
    use Operations;
}

class EngineerCalculator extends Calculator
{
    use Operations;
}

$calculator = new ExtendedCalculator();
var_dump(
    $calculator
    ->add(5, 2, 5, 10, 12.5, 20.5)
    ->minus(100)
    ->multiply(2)
    ->division(5)
    ->add(12)
    ->add(10.1, 12)
    ->result()
);

