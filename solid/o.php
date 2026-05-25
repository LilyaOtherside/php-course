<?php

//enum ShippingType: string
//{
//    case GROUND = 'ground';
//    case AIR = 'air';
//    case WATER = 'water';
//}
//
//class Order
//{
//    public function __construct(
//        protected array $items = [],
//        protected ShippingType $shipping = ShippingType::GROUND
//    )
//    {
//    }
//
//    public function addItem(string $name, string $price, int $quantity = 1): void
//    {
//        $this->items[] = [
//            'name' => $name,
//            'price' => $price,
//            'quantity' => $quantity
//        ];
//    }
//
//    public function getTotal(): float
//    {
//        return round(
//            array_sum(
//                array_map(fn ($item) => $item['price'] * $item['quantity'], $this->items)
//            ),
//            2
//        );
//    }
//
//    public function setShipping(ShippingType $shipping): void
//    {
//        $this->shipping = $shipping;
//    }
//
//    public function getShippingCost(): float
//    {
//        $cost = 0;
//        if ($this->shipping === ShippingType::GROUND) {
//            if ($this->getTotal() > 100) {
//                return $cost;
//            }
//
//            $cost = max(10, rand(1, 5) * 1.5);
//        }
//
//        if ($this->shipping === ShippingType::AIR) {
//            $cost = max(20, rand(1, 5) * 3);
//        }
//
//        if ($this->shipping === ShippingType::WATER) {
//            $cost = max(15, rand(1, 5) * 2);
//        }
//
//        return round($cost, 2);
//    }
//}
//
//$order = new Order();
//
//$order->addItem('Laptop', 544.5);
//$order->addItem('Pen', 0.3, 5);
//
//$order->setShipping(ShippingType::AIR);
//
//var_dump($order->getTotal());
//var_dump($order->getShippingCost());

interface Shipping
{
    public function getShippingCost(Order $order): float;
}

class GroundShipping implements Shipping
{
    public function getShippingCost(Order $order): float
    {
        if ($order->getTotal() > 100) {
            return 0;
        }

        return max(10, rand(1, 5) * 1.5);
    }
}

class AirShipping implements Shipping
{
    public function getShippingCost(Order $order): float
    {
        return max(20, rand(1, 5) * 3);
    }
}

class WaterShipping implements Shipping
{
    public function getShippingCost(Order $order): float
    {
        return max(15, rand(1, 5) * 2);
    }
}


class CourierShipping implements Shipping
{
    public function getShippingCost(Order $order): float
    {
        return max(5, rand(1, 5) * .75);
    }
}

class Order
{
    public function __construct(
        protected array $items = [],
        protected Shipping $shipping = new GroundShipping,
    )
    {
    }

    public function addItem(string $name, string $price, int $quantity = 1): void
    {
        $this->items[] = [
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ];
    }

    public function getTotal(): float
    {
        return round(
            array_sum(
                array_map(fn ($item) => $item['price'] * $item['quantity'], $this->items)
            ),
            2
        );
    }

    public function setShipping(Shipping $shipping): void
    {
        $this->shipping = $shipping;
    }

    public function getShippingCost(): float
    {
        return $this->shipping->getShippingCost($this);
    }
}

$type = $_GET['type'] ?? 'ground';
$shippingClass = match ($type) {
    'courier' => CourierShipping::class,
    'water' => WaterShipping::class,
    'air' => AirShipping::class,
    default => GroundShipping::class
};

$order = new Order();

$order->addItem('Laptop', 544.5);
$order->addItem('Pen', 0.3, 5);

$order->setShipping(new $shippingClass);

var_dump($order->getTotal());
var_dump($order->getShippingCost());
