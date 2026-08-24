<?php

interface Taxi
{
    public function getModel(): string;
    public function getPrice(): float;
}


class EconomyTaxi implements Taxi
{
    public function getModel(): string
    {
        return 'Renault Logan';
    }

    public function getPrice(): float
    {
        return 150;
    }
}


class StandardTaxi implements Taxi
{
    public function getModel(): string
    {
        return 'Toyota Camry';
    }

    public function getPrice(): float
    {
        return 300;
    }
}

class LuxuryTaxi implements Taxi
{
    public function getModel(): string
    {
        return 'Mercedes-Benz S-Class';
    }

    public function getPrice(): float
    {
        return 700;
    }
}



abstract class TaxiFactory
{
    abstract public function createTaxi(): Taxi;

    public function getTaxiInfo(): void
    {
        $taxi = $this->createTaxi();

        echo 'Модель: ' . $taxi->getModel() . PHP_EOL;
        echo 'Ціна: ' . $taxi->getPrice() . ' грн' . PHP_EOL;
    }
}



class EconomyTaxiFactory extends TaxiFactory
{
    public function createTaxi(): Taxi
    {
        return new EconomyTaxi();
    }
}

class StandardTaxiFactory extends TaxiFactory
{
    public function createTaxi(): Taxi
    {
        return new StandardTaxi();
    }
}

class LuxuryTaxiFactory extends TaxiFactory
{
    public function createTaxi(): Taxi
    {
        return new LuxuryTaxi();
    }
}



$economy = new EconomyTaxiFactory();
$economy->getTaxiInfo();

echo PHP_EOL;

$standard = new StandardTaxiFactory();
$standard->getTaxiInfo();

echo PHP_EOL;

$luxury = new LuxuryTaxiFactory();
$luxury->getTaxiInfo();